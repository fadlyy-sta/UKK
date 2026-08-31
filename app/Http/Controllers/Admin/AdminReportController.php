<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;

/**
 * Controller untuk menangani pembuatan dan ekspor laporan penjualan.
 * Menampilkan ringkasan pendapatan, produk terlaris, dan produk kurang laku.
 */
class AdminReportController extends Controller
{
    /**
     * Mengambil dan menentukan tanggal awal (startDate) dan tanggal akhir (endDate)
     * berdasarkan periode yang dipilih oleh admin.
     */
    private function getPeriodDates(Request $request): array
    {
        $period = $request->get('period', 'monthly');
        $tz = config('app.timezone', 'Asia/Jakarta');
        $now = Carbon::now($tz);

        // Menentukan rentang tanggal sesuai pilihan periode (harian, mingguan, bulanan, tahunan, atau kustom)
        switch ($period) {
            case 'daily':
            case 'today':
                $period    = 'daily';
                $startDate = $now->copy()->startOfDay();
                $endDate   = $now->copy()->endOfDay();
                break;
            case 'weekly':
            case 'this_week':
                $period    = 'weekly';
                $startDate = $now->copy()->startOfWeek();
                $endDate   = $now->copy()->endOfWeek();
                break;
            case 'monthly':
            case 'this_month':
                $period    = 'monthly';
                $startDate = $now->copy()->startOfMonth();
                $endDate   = $now->copy()->endOfMonth();
                break;
            case 'yearly':
                $period    = 'yearly';
                $startDate = $now->copy()->startOfYear();
                $endDate   = $now->copy()->endOfYear();
                break;
            case 'custom':
                if ($request->filled('start_date') && $request->filled('end_date')) {
                    $startDate = Carbon::parse($request->start_date, $tz)->startOfDay();
                    $endDate   = Carbon::parse($request->end_date, $tz)->endOfDay();
                } else {
                    $startDate = $now->copy()->startOfMonth();
                    $endDate   = $now->copy()->endOfMonth();
                }
                break;
            default:
                $period    = 'monthly';
                $startDate = $now->copy()->startOfMonth();
                $endDate   = $now->copy()->endOfMonth();
                break;
        }

        return [$period, $startDate, $endDate];
    }

    /**
     * Menampilkan halaman utama laporan penjualan.
     * Mengumpulkan data pesanan, ringkasan transaksi, produk terlaris/kurang laku, dan data grafik.
     */
    public function index(Request $request)
    {
        // 1. Dapatkan periode tanggal dari fungsi helper
        [$period, $startDate, $endDate] = $this->getPeriodDates($request);

        // 2. Ambil data pesanan yang valid (tidak dibatalkan) dalam rentang tanggal tersebut
        $query = Order::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', '!=', 'Dibatalkan')
            ->with(['user', 'orderItems.product']);

        $orders = $query->latest()->get();

        // 3. Hitung Metrik Ringkasan: Total Transaksi, Pendapatan, dan Produk Terjual
        $totalTransactions = $orders->count();
        $totalRevenue      = $orders->sum('grand_total');
        
        $orderIds       = $orders->pluck('id');
        $totalItemsSold = OrderItem::whereIn('order_id', $orderIds)->sum('quantity');

        // 4. Cari 5 Produk Terlaris berdasarkan kuantitas yang terjual
        $topSellingProducts = OrderItem::whereIn('order_id', $orderIds)
            ->selectRaw('product_name, SUM(quantity) as total_qty, SUM(subtotal) as total_sales')
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        // 5. Cari Produk Kurang Laku (penjualan terendah) di periode ini
        $salesByProduct = OrderItem::whereIn('order_id', $orderIds)
            ->selectRaw('product_id, SUM(quantity) as total_qty, SUM(subtotal) as total_sales')
            ->groupBy('product_id')
            ->get()
            ->keyBy('product_id');

        $slowSellingProducts = Product::with('category')->get()->map(function ($p) use ($salesByProduct) {
            $s = $salesByProduct->get($p->id);
            $p->sold_qty = $s ? (int) $s->total_qty : 0;
            $p->sold_sales = $s ? (float) $s->total_sales : 0;
            return $p;
        })->sortBy('sold_qty')->values()->take(5);

        // 6. Siapkan Data untuk Grafik (Chart)
        $chartLabels = [];
        $chartValues = [];

        $daysDiff = $startDate->diffInDays($endDate);

        // Jika rentang <= 31 hari, tampilkan per hari. Jika lebih, tampilkan per bulan.
        if ($daysDiff <= 31) {
            for ($d = $startDate->copy(); $d->lte($endDate); $d->addDay()) {
                $dateStr = $d->format('Y-m-d');
                $chartLabels[] = $d->locale('id')->isoFormat('D MMM');
                $rev = $orders->filter(function ($ord) use ($dateStr) {
                    return Carbon::parse($ord->created_at)->format('Y-m-d') === $dateStr;
                })->sum('grand_total');
                $chartValues[] = (float) $rev;
            }
        } else {
            for ($m = $startDate->copy()->startOfMonth(); $m->lte($endDate); $m->addMonth()) {
                $monthStr = $m->format('Y-m');
                $chartLabels[] = $m->locale('id')->isoFormat('MMM YYYY');
                $rev = $orders->filter(function ($ord) use ($monthStr) {
                    return Carbon::parse($ord->created_at)->format('Y-m') === $monthStr;
                })->sum('grand_total');
                $chartValues[] = (float) $rev;
            }
        }

        return view('admin.reports.index', compact(
            'orders',
            'period',
            'startDate',
            'endDate',
            'totalTransactions',
            'totalRevenue',
            'totalItemsSold',
            'topSellingProducts',
            'slowSellingProducts',
            'chartLabels',
            'chartValues'
        ));
    }

    /**
     * Mengekspor laporan penjualan ke dalam format PDF menggunakan library DomPDF.
     */
    public function exportPdf(Request $request)
    {
        // Dapatkan periode tanggal
        [$period, $startDate, $endDate] = $this->getPeriodDates($request);

        // Ambil data pesanan yang valid
        $orders = Order::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', '!=', 'Dibatalkan')
            ->with(['user', 'orderItems'])
            ->latest()
            ->get();

        // Hitung Ringkasan
        $totalTransactions = $orders->count();
        $totalRevenue      = $orders->sum('grand_total');
        
        $orderIds       = $orders->pluck('id');
        $totalItemsSold = OrderItem::whereIn('order_id', $orderIds)->sum('quantity');

        // Data Produk Terlaris untuk PDF
        $topSellingProducts = OrderItem::whereIn('order_id', $orderIds)
            ->selectRaw('product_name, SUM(quantity) as total_qty, SUM(subtotal) as total_sales')
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        // Data Produk Kurang Laku untuk PDF
        $salesByProduct = OrderItem::whereIn('order_id', $orderIds)
            ->selectRaw('product_id, SUM(quantity) as total_qty, SUM(subtotal) as total_sales')
            ->groupBy('product_id')
            ->get()
            ->keyBy('product_id');

        $slowSellingProducts = Product::with('category')->get()->map(function ($p) use ($salesByProduct) {
            $s = $salesByProduct->get($p->id);
            $p->sold_qty = $s ? (int) $s->total_qty : 0;
            $p->sold_sales = $s ? (float) $s->total_sales : 0;
            return $p;
        })->sortBy('sold_qty')->values()->take(5);

        // Konfigurasi DomPDF
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true); // Memungkinkan load gambar dari URL

        $dompdf = new Dompdf($options);
        
        // Render tampilan blade HTML untuk dikonversi menjadi PDF
        $html = view('admin.reports.pdf', compact(
            'orders',
            'period',
            'startDate',
            'endDate',
            'totalTransactions',
            'totalRevenue',
            'totalItemsSold',
            'topSellingProducts',
            'slowSellingProducts'
        ))->render();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait'); // Menggunakan ukuran kertas A4 secara vertikal
        $dompdf->render();

        // Tampilkan file PDF ke browser (tidak langsung download paksa)
        $filename = 'Laporan_Penjualan_KlikKartini_' . ucfirst($period) . '_' . date('Ymd_His') . '.pdf';
        return $dompdf->stream($filename, ['Attachment' => false]);
    }
}
