<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk membuat tabel categories.
 * Tabel ini berfungsi mengelompokkan produk ke dalam kategori tertentu
 * (misalnya: Sembako, Sayuran, Makanan Siap Saji, Minuman, dll).
 */
return new class extends Migration
{
    /**
     * Menjalankan migrasi untuk membuat tabel categories.
     */
    public function up(): void
    {
        // Tabel penyimpan kategori produk
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama kategori (misal: 'Sayur Segar', 'Bumbu Dapur')
            $table->string('slug')->unique(); // URL ramah SEO (misal: 'sayur-segar') dan harus unik
            $table->string('icon')->nullable(); // Class icon (FontAwesome/Lucide) untuk tampilan navigasi
            $table->string('image')->nullable(); // Path gambar sampul kategori
            $table->text('description')->nullable(); // Deskripsi lengkap tentang kategori
            $table->timestamps(); // Waktu data dibuat (created_at) dan diupdate (updated_at)
        });
    }

    /**
     * Membatalkan migrasi dengan menghapus tabel categories.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};

