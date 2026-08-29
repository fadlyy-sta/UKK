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

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();

        // 1. Overview Stat Cards
        $totalProducts = Product::count();
        $totalCustomers = User::where('role', 'user')->count();
        $totalOrders = Order::count();
        
        $todayOrders = Order::whereDate('created_at', $today)->count();
        
        $todayRevenue = Order::whereDate('created_at', $today)
            ->where('status', '!=', 'Dibatalkan')
            ->sum('grand_total');

        $monthlyRevenue = Order::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->where('status', '!=', 'Dibatalkan')
            ->sum('grand_total');

        $yearlyRevenue = Order::whereYear('created_at', Carbon::now()->year)
            ->where('status', '!=', 'Dibatalkan')
            ->sum('grand_total');

        // 2. Expiry Stat Cards & Monitoring
        $allProducts = Product::all();

        $totalExpired = $allProducts->filter(function ($p) use ($today) {
            return $p->expired_at && $p->expired_at->lt($today);
        })->count();

        $totalSegeraExpired = $allProducts->filter(function ($p) use ($today) {
            if (!$p->expired_at) return false;
            $days = (int) $today->diffInDays($p->expired_at, false);
            return $days >= 0 && $days <= 7;
        })->count();

        $totalAkanExpired = $allProducts->filter(function ($p) use ($today) {
            if (!$p->expired_at) return false;
            $days = (int) $today->diffInDays($p->expired_at, false);
            return $days > 7 && $days <= 30;
        })->count();

        $totalAmanExpired = $allProducts->filter(function ($p) use ($today) {
            if (!$p->expired_at) return true;
            $days = (int) $today->diffInDays($p->expired_at, false);
            return $days > 30;
        })->count();

        // Table Widget: "Produk yang Perlu Perhatian (Expiry Alert)"
        // Products that are already EXPIRED or expiring in <= 30 days, sorted by expired_at asc
        $expiryAlertProducts = Product::with(['category', 'primaryImage'])
            ->whereNotNull('expired_at')
            ->where('expired_at', '<=', $today->copy()->addDays(30))
            ->orderBy('expired_at', 'asc')
            ->take(6)
            ->get();

        // Low stock alert (stock <= 10)
        $lowStockProducts = Product::where('stock', '<=', 10)->with('category')->get();

        // 3. Top Selling Products (Calculated strictly from order_items & orders != Dibatalkan)
        $topSellingItems = OrderItem::whereHas('order', function ($q) {
                $q->where('status', '!=', 'Dibatalkan');
            })
            ->selectRaw('product_id, product_name, SUM(quantity) as total_qty, SUM(subtotal) as total_revenue')
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        // Attach product model instances for images & category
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

        // Data for Chart.js Top Selling Bar Chart
        $topSellingChartNames = $topProductsFormatted->pluck('name')->toArray();
        $topSellingChartQty   = $topProductsFormatted->pluck('qty_sold')->toArray();

        // 4. Slow-Selling Products (Produk Kurang Laku) Analysis with Period Filter
        $period = $request->get('period', 'all_time');
        $startDate = null;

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

        // Calculate sales per product for the selected period
        $salesQuery = OrderItem::whereHas('order', function ($q) use ($startDate) {
            $q->where('status', '!=', 'Dibatalkan');
            if ($startDate) {
                $q->where('created_at', '>=', $startDate);
            }
        })->selectRaw('product_id, SUM(quantity) as total_qty, SUM(subtotal) as total_revenue')
          ->groupBy('product_id');

        $salesByProduct = $salesQuery->get()->keyBy('product_id');

        // Map all active products and calculate sales & matrix category
        $slowSellingProducts = Product::with(['category', 'primaryImage'])
            ->get()
            ->map(function ($product) use ($salesByProduct) {
                $salesData = $salesByProduct->get($product->id);
                $qtySold = $salesData ? (int) $salesData->total_qty : 0;
                $revenue = $salesData ? (float) $salesData->total_revenue : 0;

                $product->sold_qty = $qtySold;
                $product->sold_revenue = $revenue;
                $product->matrix_category = $product->getSalesMatrixCategoryAttribute($qtySold);
                $product->matrix_badge = $product->getSalesMatrixBadgeAttribute($qtySold);

                return $product;
            })
            ->sortBy('sold_qty') // Lowest sales first
            ->values()
            ->take(6);

        // 5. Daily Sales & Monthly Sales Chart Data
        $chartDates = [];
        $chartSales = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartDates[] = $date->locale('id')->isoFormat('D MMM');
            $chartSales[] = Order::whereDate('created_at', $date)
                ->where('status', '!=', 'Dibatalkan')
                ->sum('grand_total');
        }

        // Top Categories Distribution
        $topCategories = Category::withCount('products')->get();
        $catNames = $topCategories->pluck('name');
        $catProductCounts = $topCategories->pluck('products_count');

        $recentOrders = Order::with('user')->latest()->take(5)->get();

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
