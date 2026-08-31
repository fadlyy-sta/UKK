<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

/**
 * Controller untuk mengelola data Kategori Produk.
 * Menangani proses CRUD (Create, Read, Update, Delete) kategori.
 */
class AdminCategoryController extends Controller
{
    /**
     * Menampilkan daftar semua kategori.
     */
    public function index()
    {
        // Mengambil semua data kategori beserta jumlah produk di setiap kategori
        $categories = Category::withCount('products')->get();
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Menyimpan data kategori baru ke dalam database.
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'name'        => ['required', 'string', 'max:255', 'unique:categories,name'],
            'icon'        => ['nullable', 'string'],
            'image'       => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
            'image_url'   => ['nullable', 'url'],
            'description' => ['nullable', 'string'],
        ]);

        $imagePath = $request->image_url;
        
        // Jika admin mengunggah file gambar, simpan ke storage public
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('categories', 'public');
            $imagePath = Storage::url($path);
        }

        // Simpan data kategori baru ke database
        Category::create([
            'name'        => $request->name,
            'slug'        => Str::slug($request->name), // Membuat URL yang ramah SEO (contoh: nama-kategori)
            'icon'        => $request->icon ?? 'fa-boxes', // Icon default jika kosong
            'image'       => $imagePath,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * Memperbarui data kategori yang sudah ada.
     */
    public function update(Request $request, Category $category)
    {
        // Validasi input, abaikan validasi unik untuk kategori ini sendiri
        $request->validate([
            'name'        => ['required', 'string', 'max:255', 'unique:categories,name,' . $category->id],
            'icon'        => ['nullable', 'string'],
            'image'       => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
            'description' => ['nullable', 'string'],
        ]);

        $imagePath = $category->image;
        
        // Hapus gambar jika admin memilih untuk menghapusnya
        if ($request->has('remove_image') && $request->remove_image == '1') {
            $imagePath = null;
        } 
        // Jika ada unggahan gambar baru, simpan ke storage
        elseif ($request->hasFile('image')) {
            $path = $request->file('image')->store('categories', 'public');
            $imagePath = Storage::url($path);
        }

        // Perbarui data kategori di database
        $category->update([
            'name'        => $request->name,
            'slug'        => Str::slug($request->name),
            'icon'        => $request->icon ?? $category->icon,
            'image'       => $imagePath,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    /**
     * Menghapus data kategori dari database.
     */
    public function destroy(Category $category)
    {
        // Jangan hapus kategori jika masih ada produk yang menggunakan kategori ini
        if ($category->products()->count() > 0) {
            return redirect()->route('admin.categories.index')->with('error', 'Kategori tidak dapat dihapus karena masih memiliki produk.');
        }

        // Hapus kategori jika aman
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil dihapus!');
    }
}
