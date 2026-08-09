<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Overview Stat Cards
        $totalProducts = Product::count();
        $totalCustomers = User::where('role', 'user')->count();
        $totalOrders = Order::count();
        
        $todayOrders = Order::whereDate('created_at', Carbon::today())->count();
        
        $todayRevenue = Order::whereDate('created_at', Carbon::today())
            ->where('status', '!=', 'Dibatalkan')
            ->sum('grand_total');

        $monthlyRevenue = Order::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->where('status', '!=', 'Dibatalkan')
            ->sum('grand_total');

        $yearlyRevenue = Order::whereYear('created_at', Carbon::now()->year)
            ->where('status', '!=', 'Dibatalkan')
            ->sum('grand_total');

        // Low stock products alert (stock <= 10)
        $lowStockProducts = Product::where('stock', '<=', 10)->with('category')->get();

        // Recent Orders
        $recentOrders = Order::with('user')->latest()->take(5)->get();

        // Top Customers by spending
        $topCustomers = User::where('role', 'user')
            ->withCount('orders')
            ->withSum(['orders' => function ($q) {
                $q->where('status', '!=', 'Dibatalkan');
            }], 'grand_total')
            ->orderByDesc('orders_sum_grand_total')
            ->take(5)
            ->get();

        // Realtime Chart Data: Last 7 Days Daily Sales
        $chartDates = [];
        $chartSales = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartDates[] = $date->locale('id')->isoFormat('D MMM');
            $chartSales[] = Order::whereDate('created_at', $date)
                ->where('status', '!=', 'Dibatalkan')
                ->sum('grand_total');
        }

        // Monthly Sales Chart Data (Jan - Dec current year)
        $monthlyLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $monthlySalesData = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlySalesData[] = Order::whereYear('created_at', Carbon::now()->year)
                ->whereMonth('created_at', $m)
                ->where('status', '!=', 'Dibatalkan')
                ->sum('grand_total');
        }

        // Top Categories Distribution
        $topCategories = Category::withCount('products')->get();
        $catNames = $topCategories->pluck('name');
        $catProductCounts = $topCategories->pluck('products_count');

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCustomers',
            'totalOrders',
            'todayOrders',
            'todayRevenue',
            'monthlyRevenue',
            'yearlyRevenue',
            'lowStockProducts',
            'recentOrders',
            'topCustomers',
            'chartDates',
            'chartSales',
            'monthlyLabels',
            'monthlySalesData',
            'catNames',
            'catProductCounts'
        ));
    }
}
