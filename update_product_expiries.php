<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;
use Carbon\Carbon;

$today = Carbon::today();

// Map product slugs to realistic expiry dates relative to today
$expiries = [
    // EXPIRED (Sudah Kedaluwarsa)
    'beras-premium-pandan-wangi-5kg'           => $today->copy()->subDays(12)->format('Y-m-d'),
    'susu-uht-ultra-milk-full-cream-1000ml'   => $today->copy()->subDays(3)->format('Y-m-d'),

    // SEGERA EXPIRED (1 - 7 Hari Lagi)
    'telur-ayam-negeri-segar-1kg-16-butir'     => $today->copy()->addDays(3)->format('Y-m-d'),
    'chitato-sapi-panggang-68g'                 => $today->copy()->addDays(5)->format('Y-m-d'),
    'sabun-mandi-lifebuoy-total-10-body-wash-refill-400ml' => $today->copy()->addDays(7)->format('Y-m-d'),

    // AKAN EXPIRED (8 - 30 Hari Lagi)
    'indomie-goreng-spesial-1-dus-40-pcs'      => $today->copy()->addDays(14)->format('Y-m-d'),
    'teh-celup-sosro-original-box-isi-30-sachet'=> $today->copy()->addDays(20)->format('Y-m-d'),
    'biskuit-khong-guan-red-assorted-tin-1600g' => $today->copy()->addDays(25)->format('Y-m-d'),
    'saus-sambal-abc-extra-pedas-botol-335ml'  => $today->copy()->addDays(28)->format('Y-m-d'),

    // AMAN (> 30 Hari)
    'minyak-goreng-bimoli-pouch-2-liter'       => $today->copy()->addDays(120)->format('Y-m-d'),
    'gula-pasir-gulaku-premium-1kg'             => $today->copy()->addDays(180)->format('Y-m-d'),
    'kecap-manis-bango-botol-550ml'             => $today->copy()->addDays(90)->format('Y-m-d'),
    'kopi-kapal-api-spesial-mix-box-10-sachet-x-25g' => $today->copy()->addDays(150)->format('Y-m-d'),
    'deterjen-rinso-anti-noda-powder-770g'      => $today->copy()->addDays(240)->format('Y-m-d'),
    'sunlight-cuci-piring-jeruk-nipis-755ml'    => $today->copy()->addDays(200)->format('Y-m-d'),
    'shampoo-pantene-anti-lepek-290ml'          => $today->copy()->addDays(300)->format('Y-m-d'),
];

foreach ($expiries as $slug => $expiredAt) {
    Product::where('slug', 'like', $slug . '%')->update(['expired_at' => $expiredAt]);
}

echo "Successfully updated expired_at for existing products!\n";
