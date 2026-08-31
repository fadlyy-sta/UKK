<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk membuat tabel product_images.
 * Tabel ini mendukung fitur multi-foto/galeri untuk setiap produk,
 * sehingga satu produk dapat memiliki lebih dari satu foto promosi.
 */
return new class extends Migration
{
    /**
     * Menjalankan migrasi untuk membuat tabel product_images.
     */
    public function up(): void
    {
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel products: jika produk dihapus, foto-foto terkait otomatis ikut terhapus
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->string('image_path'); // Lokasi path file foto di dalam penyimpanan (storage/public)
            $table->boolean('is_primary')->default(false); // Penanda foto utama (thumbnail) untuk katalog produk
            $table->timestamps(); // Waktu upload dan perubahan data
        });
    }

    /**
     * Membatalkan migrasi dengan menghapus tabel product_images.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_images');
    }
};

