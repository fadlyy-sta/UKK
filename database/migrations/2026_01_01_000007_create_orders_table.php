<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk membuat tabel orders (transaksi pesanan).
 * Tabel ini merupakan tabel transaksi utama yang mencatat informasi pesanan,
 * snapshot data penerima, status pesanan, total biaya, dan metode pembayaran.
 */
return new class extends Migration
{
    /**
     * Menjalankan migrasi untuk membuat tabel orders.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique(); // Nomor faktur/invoice unik transaksi
            // Relasi ke pemesan (user): jika user dihapus, pesanan terhapus (cascade)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            // Relasi ke buku alamat: diset NULL jika data master alamat dihapus agar riwayat order tetap ada
            $table->foreignId('address_id')->nullable()->constrained('addresses')->onDelete('set null');
            // Snapshot data penerima dan alamat saat order dibuat (mencegah data lama berubah jika user edit alamat)
            $table->string('recipient_name'); // Nama penerima pesanan
            $table->string('recipient_phone'); // Nomor kontak penerima
            $table->text('full_address'); // Salinan alamat lengkap tujuan saat transaksi
            // Status alur kerja (workflow) pemesanan barang
            $table->enum('status', [
                'Menunggu Pembayaran',
                'Diproses',
                'Dikemas',
                'Dikirim',
                'Sudah Tiba',
                'Siap Diambil',
                'Sudah Diambil',
                'Selesai',
                'Dibatalkan'
            ])->default('Menunggu Pembayaran');
            $table->decimal('subtotal', 12, 2); // Total harga produk sebelum ongkir dan diskon
            $table->decimal('shipping_cost', 12, 2)->default(0); // Biaya ongkos kirim kurir
            $table->decimal('discount_total', 12, 2)->default(0); // Total potongan harga / voucher diskon
            $table->decimal('grand_total', 12, 2); // Total akhir yang wajib dibayar (subtotal + ongkir - diskon)
            $table->string('payment_method')->default('Transfer Bank BCA'); // Metode pembayaran yang dipilih
            $table->text('notes')->nullable(); // Catatan atau instruksi khusus dari pembeli
            $table->string('tracking_number')->nullable(); // Nomor resi ekspedisi pengiriman
            $table->timestamp('paid_at')->nullable(); // Waktu verifikasi pembayaran berhasil
            $table->timestamps(); // Waktu pembuatan dan perubahan status order
        });
    }

    /**
     * Membatalkan migrasi dengan menghapus tabel orders.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

