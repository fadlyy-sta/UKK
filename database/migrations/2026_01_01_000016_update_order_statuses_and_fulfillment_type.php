<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('orders', 'fulfillment_type')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('fulfillment_type')->default('pickup')->after('payment_method');
            });
        }

        // Alter ENUM definition for MySQL if running on MySQL connection
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('Menunggu Pembayaran', 'Diproses', 'Dikemas', 'Dikirim', 'Sudah Tiba', 'Siap Diambil', 'Sudah Diambil', 'Selesai', 'Dibatalkan') DEFAULT 'Menunggu Pembayaran'");
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('orders', 'fulfillment_type')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('fulfillment_type');
            });
        }
    }
};
