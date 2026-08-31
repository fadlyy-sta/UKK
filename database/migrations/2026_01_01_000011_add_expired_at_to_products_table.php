<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk menambahkan kolom expired_at pada tabel products.
 * Kolom ini digunakan untuk mencatat tanggal kedaluwarsa produk,
 * terutama untuk produk makanan segar, sayur, buah, atau bumbu dapur.
 */
return new class extends Migration
{
    /**
     * Menjalankan penambahan kolom expired_at ke tabel products.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Tanggal kedaluwarsa produk (nullable karena tidak semua produk memiliki expired date ketat)
            $table->date('expired_at')->nullable()->after('status');
        });
    }

    /**
     * Membatalkan perubahan dengan menghapus kolom expired_at.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('expired_at');
        });
    }
};

