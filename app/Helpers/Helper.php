<?php

namespace App\Helpers;

use Carbon\Carbon;
use App\Models\Order;

class Helper
{
    /**
     * Memformat angka menjadi format mata uang Rupiah (Rp).
     * Contoh: 50000 menjadi Rp 50.000
     */
    public static function rp($amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }

    /**
     * Memformat tanggal menjadi format Bahasa Indonesia.
     * Contoh: "2026-08-21" menjadi "Jum 21 Agustus 2026".
     * Parameter $withTime digunakan jika ingin menampilkan jam.
     */
    public static function tgl_indo($date, bool $withTime = false): string
    {
        if (!$date) return '-';
        
        $carbon = Carbon::parse($date)->locale('id');
        $format = $withTime ? 'D MMMM Y, HH:mm' : 'D MMMM Y';
        
        return $carbon->isoFormat($format);
    }

    /**
     * Membuat tampilan label HTML (Badge) untuk Status Pesanan.
     * Fungsi ini memberikan warna dan ikon berbeda pada setiap status
     * agar mudah dibaca oleh pengguna di halaman antarmuka.
     */
    public static function orderStatusBadge(string $status): string
    {
        $badges = [
            'Menunggu Pembayaran' => '<span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold"><i class="fas fa-clock me-1"></i> MENUNGGU PEMBAYARAN</span>',
            'Diproses'            => '<span class="badge bg-info text-dark px-3 py-2 rounded-pill fw-bold"><i class="fas fa-sync-alt fa-spin me-1"></i> SEDANG DIPROSES</span>',
            'Dikemas'             => '<span class="badge bg-primary px-3 py-2 rounded-pill fw-bold"><i class="fas fa-box me-1"></i> SEDANG DIKEMAS</span>',
            'Dikirim'             => '<span class="badge bg-info text-white px-3 py-2 rounded-pill fw-bold"><i class="fas fa-shipping-fast me-1"></i> SEDANG DIKIRIM</span>',
            'Sudah Tiba'          => '<span class="badge bg-primary text-white px-3 py-2 rounded-pill fw-bold"><i class="fas fa-map-marker-alt me-1"></i> SUDAH TIBA</span>',
            'Siap Diambil'        => '<span class="badge bg-success text-white px-3 py-2 rounded-pill fw-bold"><i class="fas fa-store me-1"></i> SIAP DIAMBIL DI TOKO</span>',
            'Sudah Diambil'       => '<span class="badge bg-secondary text-white px-3 py-2 rounded-pill fw-bold"><i class="fas fa-check-double me-1"></i> SUDAH DIAMBIL</span>',
            'Selesai'             => '<span class="badge bg-success px-3 py-2 rounded-pill fw-bold"><i class="fas fa-check-circle me-1"></i> PESANAN SELESAI</span>',
            'Dibatalkan'          => '<span class="badge bg-danger px-3 py-2 rounded-pill fw-bold"><i class="fas fa-times-circle me-1"></i> DIBATALKAN</span>',
        ];

        return $badges[$status] ?? '<span class="badge bg-secondary px-3 py-2 rounded-pill">' . e($status) . '</span>';
    }

    /**
     * Menghasilkan teks penjelasan yang mudah dipahami (User-Friendly) untuk setiap status pesanan.
     * Penjelasan ini biasanya ditampilkan di halaman rincian pesanan pembeli agar mereka tahu apa yang sedang terjadi.
     */
    public static function orderStatusDescription(string $status): string
    {
        $descriptions = [
            'Menunggu Pembayaran' => 'Pesanan Anda telah dibuat. Silakan selesaikan pembayaran Anda.',
            'Diproses'            => 'Pembayaran berhasil. Pesanan Anda sedang disiapkan oleh tim toko KlikKartini.',
            'Dikemas'             => 'Pesanan Anda sedang disiapkan dan dikemas dengan rapi oleh tim toko.',
            'Dikirim'             => 'Pesanan sedang dalam perjalanan.',
            'Sudah Tiba'          => 'Pesanan Anda telah tiba. Silakan konfirmasi setelah Anda menerima barang.',
            'Siap Diambil'        => 'Pesanan Anda sudah siap! Silakan datang langsung ke toko KlikKartini untuk mengambil pesanan Anda.',
            'Sudah Diambil'       => 'Pesanan telah berhasil diambil di toko KlikKartini.',
            'Selesai'             => 'Pesanan telah selesai dan dikonfirmasi.',
            'Dibatalkan'          => 'Pesanan ini telah dibatalkan.',
        ];

        return $descriptions[$status] ?? 'Status pesanan Anda saat ini: ' . $status;
    }

    /**
     * Membuat nomor tagihan (Invoice) secara otomatis dan unik untuk setiap pesanan.
     * Format yang digunakan adalah: INV/KK/TAHUN BULAN TANGGAL/5_KODE_ACAK
     * Contoh: INV/KK/20260831/A1B2C
     */
    public static function generateInvoiceNumber(): string
    {
        $prefix = 'INV/KK/' . date('Ymd') . '/';
        $random = strtoupper(substr(uniqid(), -5));

        while (Order::where('invoice_number', $prefix . $random)->exists()) {
            $random = strtoupper(substr(uniqid(), -5));
        }

        return $prefix . $random;
    }
}
