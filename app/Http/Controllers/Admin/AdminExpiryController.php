<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminExpiryController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();

        // Global Statistics
        $allProducts = Product::all();
        
        $totalExpired = $allProducts->filter(function ($p) use ($today) {
            return $p->expired_at && $p->expired_at->lt($today);
        })->count();

        $totalSegera = $allProducts->filter(function ($p) use ($today) {
            if (!$p->expired_at) return false;
            $days = (int) $today->diffInDays($p->expired_at, false);
            return $days >= 0 && $days <= 7;
        })->count();

        $totalAkan = $allProducts->filter(function ($p) use ($today) {
            if (!$p->expired_at) return false;
            $days = (int) $today->diffInDays($p->expired_at, false);
            return $days > 7 && $days <= 30;
        })->count();

        $totalAman = $allProducts->filter(function ($p) use ($today) {
            if (!$p->expired_at) return true;
            $days = (int) $today->diffInDays($p->expired_at, false);
            return $days > 30;
        })->count();

        // Main Query
        $query = Product::with(['category', 'primaryImage']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        // Category Filter
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Status Expiry Filter
        if ($request->filled('status') && $request->status !== 'all') {
            $status = $request->status;
            if ($status === 'expired') {
                $query->whereNotNull('expired_at')->where('expired_at', '<', $today);
            } elseif ($status === 'segera') {
                $query->whereNotNull('expired_at')
                      ->where('expired_at', '>=', $today)
                      ->where('expired_at', '<=', $today->copy()->addDays(7));
            } elseif ($status === 'akan') {
                $query->whereNotNull('expired_at')
                      ->where('expired_at', '>', $today->copy()->addDays(7))
                      ->where('expired_at', '<=', $today->copy()->addDays(30));
            } elseif ($status === 'aman') {
                $query->where(function ($q) use ($today) {
                    $q->whereNull('expired_at')
                      ->orWhere('expired_at', '>', $today->copy()->addDays(30));
                });
            }
        }

        // Sorting (default: expired_at ascending so most urgent is top)
        $sort = $request->get('sort', 'expired_asc');
        switch ($sort) {
            case 'expired_desc':
                $query->orderBy('expired_at', 'desc');
                break;
            case 'stock_asc':
                $query->orderBy('stock', 'asc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            default:
                $query->orderByRaw('CASE WHEN expired_at IS NULL THEN 1 ELSE 0 END, expired_at ASC');
                break;
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::all();

        return view('admin.expiry.index', compact(
            'products',
            'categories',
            'totalExpired',
            'totalSegera',
            'totalAkan',
            'totalAman'
        ));
    }
}
