<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

/**
 * Migration untuk memperbarui skema tabel orders:
 * 1. Menambahkan kolom fulfillment_type (metode pemenuhan: ambil di toko / pickup vs kirim ke alamat / delivery).
 * 2. Memperbarui nilai ENUM status pesanan agar mendukung alur pickup (Siap Diambil, Sudah Diambil).
 */
return new class extends Migration
{
    /**
     * Menjalankan pembaruan skema tabel orders.
     */
    public function up(): void
    {
        // Menambahkan tipe pemenuhan pesanan (pickup atau delivery)
        if (!Schema::hasColumn('orders', 'fulfillment_type')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('fulfillment_type')->default('pickup')->after('payment_method'); // Opsi: 'pickup' (ambil di toko) atau 'delivery' (dikirim kurir)
            });
        }

        // Menyesuaikan daftar nilai ENUM status pemesanan di MySQL agar sinkron dengan fitur pickup
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('Menunggu Pembayaran', 'Diproses', 'Dikemas', 'Dikirim', 'Sudah Tiba', 'Siap Diambil', 'Sudah Diambil', 'Selesai', 'Dibatalkan') DEFAULT 'Menunggu Pembayaran'");
        }
    }

    /**
     * Membatalkan perubahan skema orders.
     */
    public function down(): void
    {
        if (Schema::hasColumn('orders', 'fulfillment_type')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('fulfillment_type');
            });
        }
    }
};

