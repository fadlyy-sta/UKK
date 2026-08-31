<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk membuat tabel products.
 * Tabel ini merupakan inti dari katalog e-commerce yang menyimpan seluruh data barang dagangan,
 * harga, diskon, stok, berat untuk kalkulasi ongkos kirim, dan status publikasi.
 */
return new class extends Migration
{
    /**
     * Menjalankan migrasi untuk membuat tabel products.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel categories: jika kategori dihapus, produk dalam kategori tersebut ikut terhapus (cascade)
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('name'); // Nama produk
            $table->string('slug')->unique(); // URL unik ramah SEO untuk halaman detail produk
            $table->decimal('price', 12, 2); // Harga normal produk
            $table->integer('discount_percent')->default(0); // Persentase diskon (0-100%)
            $table->decimal('discount_price', 12, 2)->nullable(); // Harga setelah diskon (jika ada promo)
            $table->integer('stock')->default(0); // Jumlah stok fisik barang yang tersedia
            $table->integer('weight_grams')->default(100); // Berat produk dalam satuan gram untuk menghitung ongkos kirim
            $table->text('description')->nullable(); // Deskripsi detail dan spesifikasi produk
            $table->boolean('is_featured')->default(false); // Penanda produk unggulan/rekomendasi di beranda
            $table->boolean('is_promo')->default(false); // Penanda apakah produk masuk dalam program flash sale / promo
            $table->enum('status', ['active', 'inactive'])->default('active'); // Status tayang produk (aktif = tampil di web)
            $table->softDeletes(); // Fitur soft delete (deleted_at) agar riwayat transaksi masa lalu tetap utuh
            $table->timestamps(); // Waktu data dibuat (created_at) dan diperbarui (updated_at)
        });
    }

    /**
     * Membatalkan migrasi dengan menghapus tabel products.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

