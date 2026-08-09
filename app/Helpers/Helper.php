<?php

namespace App\Helpers;

use Carbon\Carbon;

class Helper
{
    /**
     * Format currency to Indonesian Rupiah
     */
    public static function rp($amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }

    /**
     * Format date to Indonesian Format
     */
    public static function tgl_indo($date, bool $withTime = false): string
    {
        if (!$date) return '-';
        
        $carbon = Carbon::parse($date)->locale('id');
        $format = $withTime ? 'D MMMM Y, HH:mm' : 'D MMMM Y';
        
        return $carbon->isoFormat($format);
    }

    /**
     * Generate Order Status Badge HTML
     */
    public static function orderStatusBadge(string $status): string
    {
        $badges = [
            'Menunggu Pembayaran' => '<span class="badge bg-warning text-dark px-3 py-2 rounded-pill"><i class="fas fa-clock me-1"></i> Menunggu Pembayaran</span>',
            'Diproses'            => '<span class="badge bg-info text-dark px-3 py-2 rounded-pill"><i class="fas fa-cogs me-1"></i> Diproses</span>',
            'Dikemas'             => '<span class="badge bg-primary px-3 py-2 rounded-pill"><i class="fas fa-box me-1"></i> Dikemas</span>',
            'Dikirim'             => '<span class="badge bg-secondary px-3 py-2 rounded-pill"><i class="fas fa-shipping-fast me-1"></i> Dikirim</span>',
            'Selesai'             => '<span class="badge bg-success px-3 py-2 rounded-pill"><i class="fas fa-check-circle me-1"></i> Selesai</span>',
            'Dibatalkan'          => '<span class="badge bg-danger px-3 py-2 rounded-pill"><i class="fas fa-times-circle me-1"></i> Dibatalkan</span>',
        ];

        return $badges[$status] ?? '<span class="badge bg-secondary px-3 py-2 rounded-pill">' . e($status) . '</span>';
    }

    /**
     * Generate unique Invoice Number
     */
    public static function generateInvoiceNumber(): string
    {
        return 'INV/KK/' . date('Ymd') . '/' . strtoupper(substr(uniqid(), -5));
    }
}
