<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductPackaging;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

/**
 * Controller untuk mengelola data Produk.
 * Menangani proses CRUD produk, variasi kemasan (packaging), gambar produk, serta fitur tong sampah (Soft Delete).
 */
class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'images', 'primaryImage', 'packagings']);

        // Fitur pencarian berdasarkan nama atau deskripsi produk
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan kategori produk
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter berdasarkan status produk (aktif/tidak aktif)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Fitur pengurutan data (Sorting)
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

    /**
     * Menampilkan form untuk menambahkan produk baru.
     */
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

            // Validasi khusus untuk pilihan variasi kemasan (Packaging)
            'packagings'                      => ['nullable', 'array'],
            'packagings.*.name'               => ['required_with:packagings', 'string', 'max:100'],
            'packagings.*.price'              => ['required_with:packagings', 'numeric', 'min:0'],
            'packagings.*.multiplier_qty'    => ['nullable', 'integer', 'min:1'],
        ]);

        DB::beginTransaction();
        try {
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

            // Proses menyimpan gambar produk yang diunggah oleh admin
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

            // Proses menyimpan gambar melalui link/URL eksternal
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

            // Mengatur gambar default (bawaan) jika admin tidak memasukkan gambar
            if ($product->images()->count() === 0) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=800&q=80',
                    'is_primary' => true,
                ]);
            }

            // Proses menyimpan variasi kemasan yang dimasukkan oleh admin
            if ($request->filled('packagings') && is_array($request->packagings)) {
                $isDefaultSet = false;
                foreach ($request->packagings as $pkg) {
                    if (!empty($pkg['name']) && isset($pkg['price'])) {
                        $isDefault = isset($pkg['is_default']) && $pkg['is_default'];
                        if (!$isDefaultSet && $isDefault) {
                            $isDefaultSet = true;
                        }

                        ProductPackaging::create([
                            'product_id'     => $product->id,
                            'name'           => trim($pkg['name']),
                            'price'          => $pkg['price'],
                            'multiplier_qty' => $pkg['multiplier_qty'] ?? 1,
                            'is_default'     => $isDefault,
                        ]);
                    }
                }
            }

            // Memastikan produk minimal memiliki 1 kemasan default ('1 Pcs') jika admin tidak mengisi kemasan
            if ($product->packagings()->count() === 0) {
                ProductPackaging::create([
                    'product_id'     => $product->id,
                    'name'           => '1 Pcs',
                    'price'          => $product->effective_price,
                    'multiplier_qty' => 1,
                    'is_default'     => true,
                ]);
            }

            DB::commit();
            return redirect()->route('admin.products.index')->with('success', 'Produk dan opsi kemasan berhasil ditambahkan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menambahkan produk: ' . $e->getMessage());
        }
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $product->load(['images', 'packagings']);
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

            // Validasi khusus untuk pilihan variasi kemasan (Packaging)
            'packagings'                      => ['nullable', 'array'],
            'packagings.*.name'               => ['required_with:packagings', 'string', 'max:100'],
            'packagings.*.price'              => ['required_with:packagings', 'numeric', 'min:0'],
            'packagings.*.multiplier_qty'    => ['nullable', 'integer', 'min:1'],
        ]);

        DB::beginTransaction();
        try {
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

            // Memperbarui variasi kemasan dengan menghapus yang lama dan menyimpan yang baru (Sync)
            if ($request->has('packagings') && is_array($request->packagings)) {
                // Menghapus data kemasan lama untuk mencegah data ganda
                $product->packagings()->delete();

                foreach ($request->packagings as $index => $pkg) {
                    if (!empty($pkg['name']) && isset($pkg['price'])) {
                        $isDefault = isset($pkg['is_default']) && $pkg['is_default'];

                        ProductPackaging::create([
                            'product_id'     => $product->id,
                            'name'           => trim($pkg['name']),
                            'price'          => $pkg['price'],
                            'multiplier_qty' => $pkg['multiplier_qty'] ?? 1,
                            'is_default'     => $isDefault || ($index === 0),
                        ]);
                    }
                }
            }

            // Mengatur kemasan default ('1 Pcs') jika tidak ada kemasan yang tersedia
            if ($product->packagings()->count() === 0) {
                ProductPackaging::create([
                    'product_id'     => $product->id,
                    'name'           => '1 Pcs',
                    'price'          => $product->effective_price,
                    'multiplier_qty' => 1,
                    'is_default'     => true,
                ]);
            }

            DB::commit();
            return redirect()->route('admin.products.index')->with('success', 'Data produk dan kemasan berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui produk: ' . $e->getMessage());
        }
    }

    public function destroy(Request $request, Product $product)
    {
        $isJsonRequest = $request->ajax() || $request->expectsJson() || $request->wantsJson() || $request->header('Accept') === 'application/json';

        $productName = $product->name;
        $product->delete();

        if ($isJsonRequest) {
            return response()->json([
                'success' => true,
                'message' => 'Produk "' . $productName . '" berhasil dipindahkan ke sampah.'
            ]);
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk "' . $productName . '" berhasil dipindahkan ke Sampah (Soft Delete).');
    }

    /**
     * Menampilkan daftar produk yang berada di dalam tong sampah.
     */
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
