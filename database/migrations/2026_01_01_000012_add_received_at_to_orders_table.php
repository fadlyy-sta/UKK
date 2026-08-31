<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk menambahkan kolom received_at pada tabel orders.
 * Kolom ini mencatat timestamp saat pesanan telah sampai dan diterima oleh pembeli,
 * atau saat barang selesai diambil langsung (pickup) di toko.
 */
return new class extends Migration
{
    /**
     * Menjalankan penambahan kolom received_at ke tabel orders.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Waktu konfirmasi penerimaan pesanan oleh pembeli atau kurir
            $table->timestamp('received_at')->nullable()->after('paid_at');
        });
    }

    /**
     * Membatalkan perubahan dengan menghapus kolom received_at.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('received_at');
        });
    }
};

