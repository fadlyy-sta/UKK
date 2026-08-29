<?php

namespace App\Services;

use App\Models\Address;

class ShippingService
{
    /**
     * Official Toko Kartini Location Coordinates & Address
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
     * Calculate Haversine distance in kilometers between store and target lat/lng
     */
    public static function calculateHaversineDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        return 0.0;
    }

    /**
     * Resolve latitude and longitude for a given Address instance or full address text
     */
    public static function resolveCoordinates(?Address $address, string $fullAddressText = ''): ?array
    {
        return [
            'lat' => self::STORE_LAT,
            'lng' => self::STORE_LNG,
        ];
    }

    /**
     * Calculate Distance & Shipping Cost for Pickup Only System (Always Rp 0)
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
