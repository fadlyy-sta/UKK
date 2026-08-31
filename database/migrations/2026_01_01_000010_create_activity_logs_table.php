<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk membuat tabel activity_logs (catatan aktivitas audit).
 * Berfungsi untuk merekam tindakan penting yang dilakukan oleh pengguna/admin
 * (seperti login, perubahan stok produk, verifikasi pembayaran, dsb).
 */
return new class extends Migration
{
    /**
     * Menjalankan migrasi untuk membuat tabel activity_logs.
     */
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel users: siapa yang melakukan aksi (opsional/nullable jika dilakukan oleh sistem atau tamu)
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('action'); // Kode atau nama aksi (contoh: 'LOGIN', 'CREATE_PRODUCT', 'UPDATE_STATUS')
            $table->text('description')->nullable(); // Keterangan detail mengenai aksi yang dilakukan
            $table->string('ip_address')->nullable(); // Alamat IP pengguna saat melakukan aksi
            $table->timestamps(); // Waktu aksi dicatat
        });
    }

    /**
     * Membatalkan migrasi dengan menghapus tabel activity_logs.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};

