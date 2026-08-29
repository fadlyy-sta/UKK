<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->get();
        
        $featuredProducts = Product::where('status', 'active')
            ->where('is_featured', true)
            ->with(['category', 'images', 'primaryImage'])
            ->take(8)
            ->get();

        $promoProducts = Product::where('status', 'active')
            ->where('discount_percent', '>', 0)
            ->with(['category', 'images', 'primaryImage'])
            ->take(8)
            ->get();

        $latestProducts = Product::where('status', 'active')
            ->latest()
            ->with(['category', 'images', 'primaryImage'])
            ->take(8)
            ->get();

        // Statistics for Landing Page
        $totalOrdersCount = Order::count() + 1250; // Real DB count + baseline
        $totalSatisfiedCustomers = User::where('role', 'user')->count() + 980;
        $totalActiveProducts = Product::where('status', 'active')->count();

        return view('home', compact(
            'categories',
            'featuredProducts',
            'promoProducts',
            'latestProducts',
            'totalOrdersCount',
            'totalSatisfiedCustomers',
            'totalActiveProducts'
        ));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function howToShop()
    {
        return view('pages.how-to-shop');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function pickupInfo()
    {
        return view('pages.pickup-info');
    }
}
