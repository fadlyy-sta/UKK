<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk mengintegrasikan Payment Gateway Midtrans.
 * Menambahkan token Snap pada tabel orders dan informasi transaksi gateway
 * (transaction_id, payment_type) pada tabel payments.
 */
return new class extends Migration
{
    /**
     * Menjalankan penambahan kolom integrasi Midtrans.
     */
    public function up(): void
    {
        // Menambahkan Snap Token ke tabel orders untuk membuka popup pembayaran Midtrans Snap
        if (!Schema::hasColumn('orders', 'snap_token')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('snap_token')->nullable()->after('notes'); // Token sesi pembayaran Midtrans
            });
        }

        // Menambahkan detail transaksi gateway ke tabel payments
        if (!Schema::hasColumn('payments', 'transaction_id')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->string('transaction_id')->nullable()->after('payment_method'); // ID transaksi resmi dari Midtrans
                $table->string('payment_type')->nullable()->after('transaction_id'); // Tipe channel bayar (misal: 'qris', 'bank_transfer', 'gopay')
            });
        }
    }

    /**
     * Membatalkan perubahan dengan menghapus kolom integrasi Midtrans.
     */
    public function down(): void
    {
        if (Schema::hasColumn('orders', 'snap_token')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('snap_token');
            });
        }

        if (Schema::hasColumn('payments', 'transaction_id')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->dropColumn(['transaction_id', 'payment_type']);
            });
        }
    }
};

