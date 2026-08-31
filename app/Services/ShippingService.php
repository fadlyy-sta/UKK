<?php

namespace App\Services;

use App\Models\Address;

class ShippingService
{
    /**
     * Koordinat dan Alamat Resmi Toko Kartini.
     * Digunakan sebagai titik acuan lokasi toko fisik.
     * Google Maps Reference: -6.961364899564943, 110.46898666955299
     */
    public const STORE_LAT = -6.961364899564943;
    public const STORE_LNG = 110.46898666955299;
    public const STORE_ADDRESS = 'Toko Kartini, Genuk, Kota Semarang, Jawa Tengah 50117';

    public const RATE_PER_KM = 0;
    public const FREE_SHIPPING_MAX_DIST = 999.0;
    public const FREE_SHIPPING_MIN_SUBTOTAL = 0;
    public const MAX_SHIPPING_COST = 0;

    /**
     * Menghitung jarak menggunakan rumus Haversine.
     * Karena saat ini hanya menggunakan sistem Ambil di Toko, jarak selalu diatur menjadi 0.
     */
    public static function calculateHaversineDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        return 0.0;
    }

    /**
     * Menentukan koordinat tujuan pengiriman.
     * Karena sistem saat ini adalah Ambil di Toko, koordinat akan selalu diarahkan ke lokasi toko fisik.
     */
    public static function resolveCoordinates(?Address $address, string $fullAddressText = ''): ?array
    {
        return [
            'lat' => self::STORE_LAT,
            'lng' => self::STORE_LNG,
        ];
    }

    /**
     * Menghitung Informasi Pengiriman dan Jarak untuk Sistem Ambil di Toko (Click-and-Collect).
     * 
     * Sistem Ambil di Toko:
     * - Pembeli memesan dan membayar melalui aplikasi (Click).
     * - Tidak ada biaya pengiriman (Ongkos kirim selalu Rp 0).
     * - Pembeli harus datang langsung ke alamat toko fisik untuk mengambil pesanan (Collect).
     */
    public static function calculateShippingInfo(?Address $address, float $subtotal, string $fullAddressText = ''): array
    {
        return [
            'valid'                  => true,
            'distance_km'            => 0,
            'shipping_cost'          => 0,
            'is_free_shipping'       => true,
            'formatted_distance'     => 'Ambil di Toko',
            'formatted_shipping_cost'=> 'Rp 0 (Ambil di Toko)',
            'grand_total'            => $subtotal,
            'store_address'          => self::STORE_ADDRESS,
        ];
    }
}
