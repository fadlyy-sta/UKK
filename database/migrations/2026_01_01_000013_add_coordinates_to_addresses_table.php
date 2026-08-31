<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk menambahkan kolom koordinat peta (latitude & longitude) pada tabel addresses.
 * Digunakan untuk integrasi peta (Google Maps / OpenStreetMap) dan perhitungan jarak pengiriman akurat.
 */
return new class extends Migration
{
    /**
     * Menjalankan penambahan kolom koordinat ke tabel addresses.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('addresses', 'latitude')) {
            Schema::table('addresses', function (Blueprint $table) {
                $table->decimal('latitude', 10, 7)->nullable()->after('postal_code'); // Titik koordinat garis lintang (latitude)
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude'); // Titik koordinat garis bujur (longitude)
            });
        }
    }

    /**
     * Membatalkan perubahan dengan menghapus kolom koordinat.
     */
    public function down(): void
    {
        if (Schema::hasColumn('addresses', 'latitude')) {
            Schema::table('addresses', function (Blueprint $table) {
                $table->dropColumn(['latitude', 'longitude']);
            });
        }
    }
};

