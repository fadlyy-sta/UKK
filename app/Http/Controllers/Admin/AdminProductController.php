<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'images', 'primaryImage']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Sorting
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'stock_low':
                $query->orderBy('stock', 'asc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'expired_asc':
                $query->orderByRaw('CASE WHEN expired_at IS NULL THEN 1 ELSE 0 END, expired_at ASC');
                break;
            default:
                $query->latest();
                break;
        }

        $products = $query->paginate(10)->withQueryString();
        $categories = Category::all();
        $trashedCount = Product::onlyTrashed()->count();

        return view('admin.products.index', compact('products', 'categories', 'trashedCount'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'      => ['required', 'exists:categories,id'],
            'name'             => ['required', 'string', 'max:255'],
            'price'            => ['required', 'numeric', 'min:0'],
            'discount_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'stock'            => ['required', 'integer', 'min:0'],
            'weight_grams'     => ['required', 'integer', 'min:1'],
            'expired_at'       => ['nullable', 'date'],
            'description'      => ['nullable', 'string'],
            'status'           => ['required', 'in:active,inactive'],
            'images.*'         => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'image_urls.*'     => ['nullable', 'url'],
        ]);

        $price = $request->price;
        $discountPercent = $request->discount_percent ?? 0;
        $discountPrice = null;

        if ($discountPercent > 0) {
            $discountPrice = $price - ($price * ($discountPercent / 100));
        }

        $product = Product::create([
            'category_id'      => $request->category_id,
            'name'             => $request->name,
            'slug'             => Str::slug($request->name) . '-' . time(),
            'price'            => $price,
            'discount_percent' => $discountPercent,
            'discount_price'   => $discountPrice,
            'stock'            => $request->stock,
            'weight_grams'     => $request->weight_grams,
            'expired_at'       => $request->expired_at,
            'description'      => $request->description,
            'is_featured'      => $request->has('is_featured'),
            'is_promo'         => $request->has('is_promo') || ($discountPercent > 0),
            'status'           => $request->status,
        ]);

        // Uploaded Images
        $isPrimary = true;
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => Storage::url($path),
                    'is_primary' => $isPrimary,
                ]);
                $isPrimary = false;
            }
        }

        // External Image URLs if provided
        if ($request->filled('image_urls')) {
            foreach ($request->image_urls as $url) {
                if (!empty($url)) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $url,
                        'is_primary' => $isPrimary,
                    ]);
                    $isPrimary = false;
                }
            }
        }

        // Fallback default image if none provided
        if ($product->images()->count() === 0) {
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => '/storage/products/beras_pandan_wangi_5kg.jpg',
                'is_primary' => true,
            ]);
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $product->load('images');
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id'      => ['required', 'exists:categories,id'],
            'name'             => ['required', 'string', 'max:255'],
            'price'            => ['required', 'numeric', 'min:0'],
            'discount_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'stock'            => ['required', 'integer', 'min:0'],
            'weight_grams'     => ['required', 'integer', 'min:1'],
            'expired_at'       => ['nullable', 'date'],
            'description'      => ['nullable', 'string'],
            'status'           => ['required', 'in:active,inactive'],
            'images.*'         => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $price = $request->price;
        $discountPercent = $request->discount_percent ?? 0;
        $discountPrice = null;

        if ($discountPercent > 0) {
            $discountPrice = $price - ($price * ($discountPercent / 100));
        }

        $product->update([
            'category_id'      => $request->category_id,
            'name'             => $request->name,
            'slug'             => Str::slug($request->name) . '-' . $product->id,
            'price'            => $price,
            'discount_percent' => $discountPercent,
            'discount_price'   => $discountPrice,
            'stock'            => $request->stock,
            'weight_grams'     => $request->weight_grams,
            'expired_at'       => $request->expired_at,
            'description'      => $request->description,
            'is_featured'      => $request->has('is_featured'),
            'is_promo'         => $request->has('is_promo') || ($discountPercent > 0),
            'status'           => $request->status,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => Storage::url($path),
                    'is_primary' => ($product->images()->count() === 0),
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Data produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dipindahkan ke Sampah (Soft Delete).');
    }

    public function trash()
    {
        $products = Product::onlyTrashed()->with('category')->paginate(10);
        return view('admin.products.trash', compact('products'));
    }

    public function restore($id)
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $product->restore();
        return redirect()->route('admin.products.trash')->with('success', 'Produk berhasil dipulihkan!');
    }

    public function forceDelete($id)
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $product->forceDelete();
        return redirect()->route('admin.products.trash')->with('success', 'Produk berhasil dihapus permanen (Hard Delete).');
    }
}
