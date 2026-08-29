<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Lokasi Resmi Toko Kartini (Origin Point)
    |--------------------------------------------------------------------------
    | Google Maps Embed Reference:
    | Lat: -6.961364899564943, Lng: 110.46898666955299
    */
    'store' => [
        'name'      => 'Toko Kartini',
        'address'   => 'Toko Kartini, Genuk, Kota Semarang, Jawa Tengah 50117',
        'city'      => 'Kota Semarang',
        'district'  => 'Genuk',
        'latitude'  => (float) env('STORE_LATITUDE', -6.961364899564943),
        'longitude' => (float) env('STORE_LONGITUDE', 110.46898666955299),
        'embed_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d990.1014483219847!2d110.46898666955299!3d-6.961364899564943!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e70f32643a8fb05%3A0xe897762c59ecbbed!2sToko%20Kartini!5e0!3m2!1sid!2sid!4v1787978128370!5m2!1sid!2sid',
    ],

    /*
    |--------------------------------------------------------------------------
    | Aturan Perhitungan Ongkir Berdasarkan Jarak (Pickup Only Rp 0)
    |--------------------------------------------------------------------------
    */
    'shipping' => [
        'rate_per_km'                 => 0,
        'free_shipping_max_dist_km'   => 999.0,
        'free_shipping_min_subtotal'  => 0,
        'max_shipping_cost'           => 0,
    ]
];
