<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/**
 * Controller utama untuk halaman Dashboard Admin.
 * Menampilkan berbagai statistik, grafik penjualan, dan peringatan kedaluwarsa produk.
 */
class AdminDashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard utama.
     * Mengambil dan menghitung data penjualan, produk, pelanggan, dan status pesanan.
     */
    public function index(Request $request)
    {
        $today = Carbon::today(); // Mengambil tanggal hari ini

        // 1. Kartu Statistik Utama (Overview Stat Cards)
        // Menghitung total data dari berbagai tabel
        $totalProducts = Product::count(); // Total seluruh produk
        $totalCustomers = User::where('role', 'user')->count(); // Total pelanggan terdaftar
        $totalOrders = Order::count(); // Total seluruh pesanan
        
        $todayOrders = Order::whereDate('created_at', $today)->count(); // Pesanan hari ini
        
        // Menghitung pendapatan hari ini (mengabaikan pesanan yang dibatalkan)
        $todayRevenue = Order::whereDate('created_at', $today)
            ->where('status', '!=', 'Dibatalkan')
            ->sum('grand_total');

        // Menghitung pendapatan bulan ini
        $monthlyRevenue = Order::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->where('status', '!=', 'Dibatalkan')
            ->sum('grand_total');

        // Menghitung pendapatan tahun ini
        $yearlyRevenue = Order::whereYear('created_at', Carbon::now()->year)
            ->where('status', '!=', 'Dibatalkan')
            ->sum('grand_total');

        // 2. Statistik Kedaluwarsa Produk & Monitoring (Expiry Stat Cards)
        $allProducts = Product::all();

        // Hitung produk yang sudah melewati tanggal kedaluwarsa
        $totalExpired = $allProducts->filter(function ($p) use ($today) {
            return $p->expired_at && $p->expired_at->lt($today);
        })->count();

        // Hitung produk yang akan kedaluwarsa dalam 0-7 hari
        $totalSegeraExpired = $allProducts->filter(function ($p) use ($today) {
            if (!$p->expired_at) return false;
            $days = (int) $today->diffInDays($p->expired_at, false);
            return $days >= 0 && $days <= 7;
        })->count();

        // Hitung produk yang akan kedaluwarsa dalam 8-30 hari
        $totalAkanExpired = $allProducts->filter(function ($p) use ($today) {
            if (!$p->expired_at) return false;
            $days = (int) $today->diffInDays($p->expired_at, false);
            return $days > 7 && $days <= 30;
        })->count();

        // Hitung produk yang masa kedaluwarsanya masih di atas 30 hari (Aman)
        $totalAmanExpired = $allProducts->filter(function ($p) use ($today) {
            if (!$p->expired_at) return true;
            $days = (int) $today->diffInDays($p->expired_at, false);
            return $days > 30;
        })->count();

        // Widget Tabel: "Produk yang Perlu Perhatian (Expiry Alert)"
        // Menampilkan 6 produk yang sudah kedaluwarsa atau akan kedaluwarsa dalam <= 30 hari
        $expiryAlertProducts = Product::with(['category', 'primaryImage'])
            ->whereNotNull('expired_at')
            ->where('expired_at', '<=', $today->copy()->addDays(30))
            ->orderBy('expired_at', 'asc')
            ->take(6)
            ->get();

        // Peringatan Stok Menipis (stok <= 10)
        $lowStockProducts = Product::where('stock', '<=', 10)->with('category')->get();

        // 3. Produk Terlaris (Top Selling Products)
        // Dihitung berdasarkan item yang dipesan dari pesanan yang tidak dibatalkan
        $topSellingItems = OrderItem::whereHas('order', function ($q) {
                $q->where('status', '!=', 'Dibatalkan');
            })
            ->selectRaw('product_id, product_name, SUM(quantity) as total_qty, SUM(subtotal) as total_revenue')
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        // Menambahkan gambar dan kategori ke data produk terlaris
        $topProductsFormatted = $topSellingItems->map(function ($item) {
            $prod = Product::with(['category', 'primaryImage'])->find($item->product_id);
            return [
                'id'            => $item->product_id,
                'name'          => $item->product_name,
                'category_name' => $prod ? $prod->category->name : 'Kelontong',
                'image_path'    => $prod && $prod->primaryImage ? $prod->primaryImage->image_path : 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=200&q=80',
                'qty_sold'      => $item->total_qty,
                'total_revenue' => $item->total_revenue,
            ];
        });

        // Menyiapkan data untuk Grafik Batang (Bar Chart) Produk Terlaris (Chart.js)
        $topSellingChartNames = $topProductsFormatted->pluck('name')->toArray();
        $topSellingChartQty   = $topProductsFormatted->pluck('qty_sold')->toArray();

        // 4. Analisis Produk Kurang Laku (Slow-Selling Products) dengan Filter Periode
        $period = $request->get('period', 'all_time');
        $startDate = null;

        // Menentukan tanggal mulai berdasarkan periode yang dipilih admin
        switch ($period) {
            case '7_days':
                $startDate = Carbon::now()->subDays(7);
                break;
            case '30_days':
                $startDate = Carbon::now()->subDays(30);
                break;
            case '3_months':
                $startDate = Carbon::now()->subMonths(3);
                break;
            case '6_months':
                $startDate = Carbon::now()->subMonths(6);
                break;
            default: // all_time
                $startDate = null;
                break;
        }

        // Hitung total penjualan per produk dalam periode yang dipilih
        $salesQuery = OrderItem::whereHas('order', function ($q) use ($startDate) {
            $q->where('status', '!=', 'Dibatalkan');
            if ($startDate) {
                $q->where('created_at', '>=', $startDate);
            }
        })->selectRaw('product_id, SUM(quantity) as total_qty, SUM(subtotal) as total_revenue')
          ->groupBy('product_id');

        $salesByProduct = $salesQuery->get()->keyBy('product_id');

        // Gabungkan seluruh produk aktif dengan data penjualan untuk mencari yang kurang laku
        $slowSellingProducts = Product::with(['category', 'primaryImage'])
            ->get()
            ->map(function ($product) use ($salesByProduct) {
                $salesData = $salesByProduct->get($product->id);
                $qtySold = $salesData ? (int) $salesData->total_qty : 0;
                $revenue = $salesData ? (float) $salesData->total_revenue : 0;

                $product->sold_qty = $qtySold;
                $product->sold_revenue = $revenue;
                
                // Mendapatkan kategori penjualan (misal: "Sangat Laku", "Kurang Laku") dari model Product
                $product->matrix_category = $product->getSalesMatrixCategoryAttribute($qtySold);
                $product->matrix_badge = $product->getSalesMatrixBadgeAttribute($qtySold);

                return $product;
            })
            ->sortBy('sold_qty') // Mengurutkan dari penjualan paling rendah ke tinggi
            ->values()
            ->take(6); // Ambil 6 produk terendah

        // 5. Data Grafik Penjualan Harian (Daily Sales Chart) untuk 7 hari terakhir
        $chartDates = [];
        $chartSales = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartDates[] = $date->locale('id')->isoFormat('D MMM');
            $chartSales[] = Order::whereDate('created_at', $date)
                ->where('status', '!=', 'Dibatalkan')
                ->sum('grand_total'); // Total penjualan di hari tersebut
        }

        // Data Distribusi Kategori (Top Categories)
        $topCategories = Category::withCount('products')->get();
        $catNames = $topCategories->pluck('name');
        $catProductCounts = $topCategories->pluck('products_count');

        // Mengambil 5 Pesanan Terbaru
        $recentOrders = Order::with('user')->latest()->take(5)->get();

        // Mengirim semua data yang sudah dihitung ke tampilan (view) dashboard
        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCustomers',
            'totalOrders',
            'todayOrders',
            'todayRevenue',
            'monthlyRevenue',
            'yearlyRevenue',
            'totalExpired',
            'totalSegeraExpired',
            'totalAkanExpired',
            'totalAmanExpired',
            'expiryAlertProducts',
            'lowStockProducts',
            'topProductsFormatted',
            'topSellingChartNames',
            'topSellingChartQty',
            'slowSellingProducts',
            'period',
            'chartDates',
            'chartSales',
            'catNames',
            'catProductCounts',
            'recentOrders'
        ));
    }
}
