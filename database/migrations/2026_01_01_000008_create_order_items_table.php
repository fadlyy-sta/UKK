<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk membuat tabel order_items.
 * Tabel ini mencatat rincian barang yang dibeli per transaksi (baris item invoice).
 * Menyimpan snapshot nama dan harga produk saat transaksi terjadi agar riwayat
 * penjualan tidak terpengaruh jika data produk di kemudian hari diubah/dihapus.
 */
return new class extends Migration
{
    /**
     * Menjalankan migrasi untuk membuat tabel order_items.
     */
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel orders: jika order induk dihapus, seluruh detail item ikut terhapus
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            // Relasi ke tabel products: diset NULL jika produk master dihapus, agar riwayat transaksi tetap terjaga
            $table->foreignId('product_id')->nullable()->constrained('products')->onDelete('set null');
            // Snapshot informasi produk saat transaksi berlangsung
            $table->string('product_name'); // Nama produk saat dibeli
            $table->decimal('product_price', 12, 2); // Harga normal per unit saat transaksi
            $table->decimal('discount_price', 12, 2)->nullable(); // Harga diskon per unit (jika sedang promo)
            $table->integer('quantity'); // Jumlah kuantitas yang dipesan
            $table->decimal('subtotal', 12, 2); // Subtotal biaya untuk baris item ini
            $table->integer('weight_grams')->default(100); // Berat per unit untuk arsip kalkulasi ongkir
            $table->timestamps(); // Waktu item dibuat dan diperbarui
        });
    }

    /**
     * Membatalkan migrasi dengan menghapus tabel order_items.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};

