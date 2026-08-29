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

class AdminReportController extends Controller
{
    private function getPeriodDates(Request $request): array
    {
        $period = $request->get('period', 'monthly');
        $tz = config('app.timezone', 'Asia/Jakarta');
        $now = Carbon::now($tz);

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

    public function index(Request $request)
    {
        [$period, $startDate, $endDate] = $this->getPeriodDates($request);

        $query = Order::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', '!=', 'Dibatalkan')
            ->with(['user', 'orderItems.product']);

        $orders = $query->latest()->get();

        // Summary Metrics
        $totalTransactions = $orders->count();
        $totalRevenue      = $orders->sum('grand_total');
        
        $orderIds       = $orders->pluck('id');
        $totalItemsSold = OrderItem::whereIn('order_id', $orderIds)->sum('quantity');

        // Top Selling Products in period
        $topSellingProducts = OrderItem::whereIn('order_id', $orderIds)
            ->selectRaw('product_name, SUM(quantity) as total_qty, SUM(subtotal) as total_sales')
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        // Slow Selling Products in period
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

        // Chart Data Generation for the Period
        $chartLabels = [];
        $chartValues = [];

        $daysDiff = $startDate->diffInDays($endDate);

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

    public function exportPdf(Request $request)
    {
        [$period, $startDate, $endDate] = $this->getPeriodDates($request);

        $orders = Order::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', '!=', 'Dibatalkan')
            ->with(['user', 'orderItems'])
            ->latest()
            ->get();

        $totalTransactions = $orders->count();
        $totalRevenue      = $orders->sum('grand_total');
        
        $orderIds       = $orders->pluck('id');
        $totalItemsSold = OrderItem::whereIn('order_id', $orderIds)->sum('quantity');

        // Top Selling Products in period for PDF
        $topSellingProducts = OrderItem::whereIn('order_id', $orderIds)
            ->selectRaw('product_name, SUM(quantity) as total_qty, SUM(subtotal) as total_sales')
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        // Slow Selling Products in period for PDF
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

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        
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
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'Laporan_Penjualan_KlikKartini_' . ucfirst($period) . '_' . date('Ymd_His') . '.pdf';
        return $dompdf->stream($filename, ['Attachment' => false]);
    }
}
