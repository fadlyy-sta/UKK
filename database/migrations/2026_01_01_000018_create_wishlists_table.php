<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk membuat tabel wishlists (daftar keinginan / produk favorit).
 * Menyimpan relasi antara pengguna dengan produk-produk yang disukai/disimpan
 * untuk dibeli di kemudian hari.
 */
return new class extends Migration
{
    /**
     * Menjalankan migrasi untuk membuat tabel wishlists.
     */
    public function up(): void
    {
        if (!Schema::hasTable('wishlists')) {
            Schema::create('wishlists', function (Blueprint $table) {
                $table->id();
                // Relasi ke tabel users: jika user dihapus, daftar wishlist miliknya ikut terhapus
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                // Relasi ke tabel products: jika produk dihapus, produk tersebut hilang dari wishlist user
                $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
                $table->timestamps(); // Waktu produk ditambahkan ke wishlist

                // Kombinasi user_id dan product_id harus unik agar tidak ada data favorit ganda
                $table->unique(['user_id', 'product_id']);
            });
        }
    }

    /**
     * Membatalkan migrasi dengan menghapus tabel wishlists.
     */
    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};

