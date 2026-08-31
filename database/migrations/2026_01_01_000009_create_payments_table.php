<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk membuat tabel payments (pembayaran).
 * Tabel ini mencatat status pembayaran, bukti transfer manual,
 * nominal yang dibayarkan, serta waktu pelunasan order.
 */
return new class extends Migration
{
    /**
     * Menjalankan migrasi untuk membuat tabel payments.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel orders: jika order dihapus, riwayat pembayaran terkait ikut terhapus
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->string('payment_method'); // Metode pembayaran yang digunakan (misal: 'Manual Transfer BCA', 'QRIS')
            // Status verifikasi pembayaran
            $table->enum('payment_status', ['pending', 'paid', 'failed', 'refunded'])->default('pending');
            $table->string('proof_of_payment')->nullable(); // Path gambar bukti transfer yang diunggah pembeli
            $table->decimal('amount', 12, 2); // Nominal dana yang harus atau telah dibayarkan
            $table->timestamp('paid_at')->nullable(); // Waktu pembayaran berhasil diverifikasi
            $table->text('notes')->nullable(); // Catatan admin (misal: alasan penolakan bukti bayar)
            $table->timestamps(); // Waktu pembuatan dan pembaruan catatan pembayaran
        });
    }

    /**
     * Membatalkan migrasi dengan menghapus tabel payments.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};

