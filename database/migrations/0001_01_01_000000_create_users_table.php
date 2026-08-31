<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk membuat tabel autentikasi dasar:
 * 1. users - Menyimpan data akun pengguna dan hak akses (admin/user)
 * 2. password_reset_tokens - Menyimpan token untuk fitur reset password via email
 * 3. sessions - Menyimpan sesi login pengguna jika menggunakan session driver database
 */
return new class extends Migration
{
    /**
     * Menjalankan migrasi untuk membuat tabel-tabel autentikasi.
     */
    public function up(): void
    {
        // Tabel utama untuk menyimpan data pengguna sistem
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama lengkap pengguna
            $table->string('email')->unique(); // Alamat email unik sebagai identitas login
            $table->string('phone')->nullable(); // Nomor telepon/WhatsApp untuk kontak pemesanan
            $table->enum('role', ['admin', 'user'])->default('user'); // Peran pengguna: admin pengelola atau customer biasa
            $table->string('avatar')->nullable(); // Path lokasi file foto profil pengguna
            $table->timestamp('email_verified_at')->nullable(); // Waktu verifikasi email akun
            $table->string('password'); // Password yang telah di-hash
            $table->rememberToken(); // Token untuk fitur "remember me" saat login
            $table->timestamps(); // Kolom created_at dan updated_at otomatis
        });

        // Tabel untuk menampung token reset password yang dikirim ke email
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary(); // Email akun yang meminta reset password
            $table->string('token'); // Token keamanan yang dihasilkan secara acak
            $table->timestamp('created_at')->nullable(); // Waktu pembuatan token untuk validasi masa berlaku
        });

        // Tabel untuk menyimpan data session login pengguna jika session driver diset ke 'database'
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary(); // ID sesi unik
            $table->foreignId('user_id')->nullable()->index(); // ID user pemilik sesi (opsional jika tamu/guest)
            $table->string('ip_address', 45)->nullable(); // Alamat IP pengguna
            $table->text('user_agent')->nullable(); // Informasi browser dan perangkat pengguna
            $table->longText('payload'); // Data sesi terenkripsi
            $table->integer('last_activity')->index(); // Timestamp aktivitas terakhir untuk tracking sesi aktif
        });
    }

    /**
     * Membatalkan migrasi dan menghapus tabel yang telah dibuat.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};

