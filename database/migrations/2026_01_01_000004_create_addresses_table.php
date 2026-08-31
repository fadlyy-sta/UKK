<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk membuat tabel addresses.
 * Tabel ini berfungsi sebagai buku alamat pengiriman pembeli (user),
 * sehingga satu pengguna dapat menyimpan banyak alamat tujuan (misal: Rumah, Kantor).
 */
return new class extends Migration
{
    /**
     * Menjalankan migrasi untuk membuat tabel addresses.
     */
    public function up(): void
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel users: jika akun user dihapus, seluruh data alamatnya ikut terhapus
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('recipient_name'); // Nama penerima paket di alamat tujuan
            $table->string('phone'); // Nomor telepon penerima untuk dihubungi kurir
            $table->string('address_label')->default('Alamat Utama'); // Label penanda alamat (contoh: 'Rumah', 'Kantor', 'Kos')
            $table->text('full_address'); // Detail nama jalan, nomor rumah, RT/RW, dan patokan
            $table->string('province')->default('Jawa Barat'); // Nama provinsi tujuan
            $table->string('city')->default('Bandung'); // Kota atau kabupaten tujuan
            $table->string('district')->nullable(); // Kecamatan / kelurahan tujuan
            $table->string('postal_code', 10)->nullable(); // Kode pos area pengiriman
            $table->boolean('is_primary')->default(true); // Penanda alamat utama yang otomatis terpilih saat checkout
            $table->timestamps(); // Waktu pembuatan dan pembaruan data alamat
        });
    }

    /**
     * Membatalkan migrasi dengan menghapus tabel addresses.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};

