<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;

/**
 * Controller untuk mengelola dan memonitor tanggal kedaluwarsa (expired) produk.
 */
class AdminExpiryController extends Controller
{
    /**
     * Menampilkan daftar produk beserta status kedaluwarsanya.
     * Mengelompokkan produk menjadi: Kedaluwarsa, Segera Kedaluwarsa, Akan Kedaluwarsa, dan Aman.
     */
    public function index(Request $request)
    {
        $today = Carbon::today(); // Ambil tanggal hari ini

        // Statistik Global
        $allProducts = Product::all();
        
        // 1. Hitung produk yang sudah melewati tanggal kedaluwarsa
        $totalExpired = $allProducts->filter(function ($p) use ($today) {
            return $p->expired_at && $p->expired_at->lt($today);
        })->count();

        // 2. Hitung produk yang akan kedaluwarsa dalam 0-7 hari ke depan (Segera)
        $totalSegera = $allProducts->filter(function ($p) use ($today) {
            if (!$p->expired_at) return false;
            $days = (int) $today->diffInDays($p->expired_at, false);
            return $days >= 0 && $days <= 7;
        })->count();

        // 3. Hitung produk yang akan kedaluwarsa dalam 8-30 hari ke depan (Akan)
        $totalAkan = $allProducts->filter(function ($p) use ($today) {
            if (!$p->expired_at) return false;
            $days = (int) $today->diffInDays($p->expired_at, false);
            return $days > 7 && $days <= 30;
        })->count();

        // 4. Hitung produk yang aman (lebih dari 30 hari atau tidak ada tanggal kedaluwarsa)
        $totalAman = $allProducts->filter(function ($p) use ($today) {
            if (!$p->expired_at) return true;
            $days = (int) $today->diffInDays($p->expired_at, false);
            return $days > 30;
        })->count();

        // Query Utama untuk Tabel Produk
        $query = Product::with(['category', 'primaryImage']);

        // Fitur Pencarian berdasarkan nama produk
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        // Filter berdasarkan kategori produk
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter berdasarkan status kedaluwarsa pilihan admin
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

        // Pengurutan data (Sorting)
        // Default: Urutkan dari tanggal kedaluwarsa paling dekat agar mudah dipantau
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
                // Tampilkan produk dengan expired_at terisi lebih dulu, baru yang kosong
                $query->orderByRaw('CASE WHEN expired_at IS NULL THEN 1 ELSE 0 END, expired_at ASC');
                break;
        }

        // Membagi data ke halaman-halaman (Pagination)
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
