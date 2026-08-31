<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

/**
 * Controller ini mengatur fitur katalog produk.
 * Menangani pencarian, penyaringan (filter) berdasarkan kategori atau harga, pengurutan, dan tampilan detail produk.
 */
class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk beserta fitur pencarian dan filternya.
     * Mendukung filter berdasarkan nama, kategori, status promo, dan rentang harga.
     */
    public function index(Request $request)
    {
        // Memulai query untuk mengambil produk yang berstatus aktif beserta relasinya
        $query = Product::where('status', 'active')->with(['category', 'primaryImage', 'images', 'packagings']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter Category
        if ($request->filled('category')) {
            $categorySlug = $request->category;
            $query->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        // Filter Promo Only
        if ($request->has('promo') && $request->promo == '1') {
            $query->where('discount_percent', '>', 0);
        }

        // Price Filter
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::withCount('products')->get();
        $selectedCategory = $request->filled('category') ? Category::where('slug', $request->category)->first() : null;

        return view('products.index', compact('products', 'categories', 'selectedCategory'));
    }

    /**
     * Menampilkan detail informasi dari satu produk spesifik berdasarkan slug-nya.
     * Juga memuat maksimal 4 produk lain dari kategori yang sama sebagai rekomendasi (Related Products).
     */
    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('status', 'active')
            ->with(['category', 'images', 'primaryImage', 'packagings'])
            ->firstOrFail();

        // Related Products from same category
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'active')
            ->with(['primaryImage', 'packagings'])
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
