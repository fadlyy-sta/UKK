<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductPackaging;

class ProductPackagingSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::where('name', 'like', '%Indomie%')
            ->orWhere('name', 'like', '%Minyak%')
            ->orWhere('name', 'like', '%Kopi%')
            ->orWhere('name', 'like', '%Beras%')
            ->get();

        foreach ($products as $product) {
            // Check if packaging already exists
            if ($product->packagings()->count() === 0) {
                // 1 Pcs (Default unit)
                ProductPackaging::create([
                    'product_id'     => $product->id,
                    'name'           => '1 Pcs',
                    'price'          => $product->effective_price,
                    'multiplier_qty' => 1,
                    'is_default'     => true,
                ]);

                if (str_contains(strtolower($product->name), 'indomie')) {
                    // 1 Pax (5 Pcs)
                    ProductPackaging::create([
                        'product_id'     => $product->id,
                        'name'           => '1 Pax (5 Pcs)',
                        'price'          => $product->effective_price * 5,
                        'multiplier_qty' => 5,
                        'is_default'     => false,
                    ]);

                    // 1 Dus (40 Pcs)
                    ProductPackaging::create([
                        'product_id'     => $product->id,
                        'name'           => '1 Dus (40 Pcs)',
                        'price'          => $product->effective_price * 40 * 0.95, // 5% bulk discount
                        'multiplier_qty' => 40,
                        'is_default'     => false,
                    ]);
                } elseif (str_contains(strtolower($product->name), 'minyak') || str_contains(strtolower($product->name), 'kopi')) {
                    // 1 Karton / Rencana (12 Pcs)
                    ProductPackaging::create([
                        'product_id'     => $product->id,
                        'name'           => '1 Dus (12 Pcs)',
                        'price'          => $product->effective_price * 12 * 0.95,
                        'multiplier_qty' => 12,
                        'is_default'     => false,
                    ]);
                }
            }
        }
    }
}
