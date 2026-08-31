<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk membuat tabel notifications.
 * Tabel ini menggunakan skema standar Database Notification bawaan Laravel
 * untuk menyimpan pemberitahuan sistem kepada pengguna maupun admin
 * (seperti pesanan baru, status pembayaran, update pengiriman, dsb).
 */
return new class extends Migration
{
    /**
     * Menjalankan migrasi untuk membuat tabel notifications.
     */
    public function up(): void
    {
        if (!Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->uuid('id')->primary(); // Primary key berupa UUID unik untuk setiap notifikasi
                $table->string('type'); // Nama class notification PHP yang memicu pemberitahuan
                $table->morphs('notifiable'); // Relasi polimorfik (notifiable_type & notifiable_id), penerima notifikasi (misal: User)
                $table->text('data'); // Konten payload detail notifikasi dalam format JSON/teks
                $table->timestamp('read_at')->nullable(); // Waktu notifikasi dibaca (NULL jika masih berstatus unread)
                $table->timestamps(); // Waktu notifikasi dibuat dan diperbarui
            });
        }
    }

    /**
     * Membatalkan migrasi dengan menghapus tabel notifications.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};

