<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk membuat tabel cart_items.
 * Tabel pivot/detail yang menyimpan rincian setiap item produk yang ada di dalam keranjang belanja.
 */
return new class extends Migration
{
    /**
     * Menjalankan migrasi untuk membuat tabel cart_items.
     */
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel carts: jika keranjang dihapus, semua item di dalamnya ikut terhapus
            $table->foreignId('cart_id')->constrained('carts')->onDelete('cascade');
            // Relasi ke tabel products: jika produk terkait dihapus dari katalog, item otomatis terhapus dari keranjang
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->integer('quantity')->default(1); // Jumlah unit barang yang ingin dibeli
            $table->decimal('unit_price', 12, 2); // Harga satuan produk saat dimasukkan ke keranjang
            $table->decimal('total_price', 12, 2); // Total harga untuk baris item ini (quantity * unit_price)
            $table->timestamps(); // Waktu item ditambahkan dan diperbarui
        });
    }

    /**
     * Membatalkan migrasi dengan menghapus tabel cart_items.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};

