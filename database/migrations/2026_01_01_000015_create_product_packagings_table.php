<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk membuat tabel product_packagings (varian kemasan produk).
 * Memungkinkan satu produk dijual dalam berbagai varian satuan/kemasan
 * (misalnya: Pcs, Pack 250g, Ikat, Dus, atau Kg), serta menambahkan relasi kemasan
 * ke dalam tabel cart_items dan order_items.
 */
return new class extends Migration
{
    /**
     * Menjalankan pembuatan tabel product_packagings dan modifikasi relasi tabel terkait.
     */
    public function up(): void
    {
        // Membuat tabel varian kemasan produk
        if (!Schema::hasTable('product_packagings')) {
            Schema::create('product_packagings', function (Blueprint $table) {
                $table->id();
                // Relasi ke tabel products: jika produk dihapus, varian kemasannya ikut terhapus
                $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
                $table->string('name'); // Nama kemasan (contoh: 'Pack 500 Gram', 'Dus isi 24', 'Ikat Sedang')
                $table->decimal('price', 12, 2); // Harga jual untuk satuan kemasan ini
                $table->integer('multiplier_qty')->default(1); // Faktor pengali unit produk dasar (contoh: 1 dus = 10 pcs)
                $table->boolean('is_default')->default(false); // Penanda apakah opsi kemasan ini dijadikan pilihan utama
                $table->timestamps(); // Waktu pembuatan dan pembaruan data kemasan
            });
        }

        // Menambahkan opsi kemasan pada item di keranjang belanja
        if (!Schema::hasColumn('cart_items', 'product_packaging_id')) {
            Schema::table('cart_items', function (Blueprint $table) {
                // Relasi ke kemasan yang dipilih (diset NULL jika master kemasan terhapus)
                $table->foreignId('product_packaging_id')->nullable()->constrained('product_packagings')->onDelete('set null')->after('product_id');
                $table->string('packaging_name')->nullable()->after('product_packaging_id'); // Snapshot label nama kemasan
            });
        }

        // Menambahkan opsi kemasan pada item riwayat pesanan (order)
        if (!Schema::hasColumn('order_items', 'product_packaging_id')) {
            Schema::table('order_items', function (Blueprint $table) {
                // Relasi ke kemasan saat transaksi dibuat
                $table->foreignId('product_packaging_id')->nullable()->constrained('product_packagings')->onDelete('set null')->after('product_id');
                $table->string('packaging_name')->nullable()->after('product_packaging_id'); // Snapshot label nama kemasan saat dibeli
            });
        }
    }

    /**
     * Membatalkan migrasi dan membersihkan foreign keys serta tabel product_packagings.
     */
    public function down(): void
    {
        if (Schema::hasColumn('order_items', 'product_packaging_id')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->dropForeign(['product_packaging_id']);
                $table->dropColumn(['product_packaging_id', 'packaging_name']);
            });
        }

        if (Schema::hasColumn('cart_items', 'product_packaging_id')) {
            Schema::table('cart_items', function (Blueprint $table) {
                $table->dropForeign(['product_packaging_id']);
                $table->dropColumn(['product_packaging_id', 'packaging_name']);
            });
        }

        Schema::dropIfExists('product_packagings');
    }
};

