<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk membuat tabel carts (keranjang belanja).
 * Berfungsi sebagai wadah penampung produk yang dipilih oleh pembeli sebelum melakukan checkout.
 * Mendukung pembeli terdaftar (berdasarkan user_id) maupun pengunjung tamu (berdasarkan session_id).
 */
return new class extends Migration
{
    /**
     * Menjalankan migrasi untuk membuat tabel carts.
     */
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel users: opsional (nullable) agar tamu yang belum login tetap bisa memasukkan produk ke keranjang
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('session_id')->nullable(); // ID sesi browser untuk mengidentifikasi keranjang milik tamu (guest)
            $table->decimal('total_price', 12, 2)->default(0); // Akumulasi total harga seluruh item dalam keranjang
            $table->timestamps(); // Waktu keranjang dibuat dan diperbarui
        });
    }

    /**
     * Membatalkan migrasi dengan menghapus tabel carts.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};

