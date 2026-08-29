<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $c1 = Category::where('slug', 'sembako-bahan-pokok')->first()->id;
        $c2 = Category::where('slug', 'minyak-bumbu-dapur')->first()->id;
        $c3 = Category::where('slug', 'minuman-susu')->first()->id;
        $c4 = Category::where('slug', 'camilan-snack')->first()->id;
        $c5 = Category::where('slug', 'sabun-kebersihan')->first()->id;
        $c6 = Category::where('slug', 'perawatan-diri')->first()->id;

        $products = [
            // Sembako
            [
                'category_id' => $c1,
                'name' => 'Beras Premium Pandan Wangi 5kg',
                'price' => 85000,
                'discount_percent' => 10,
                'discount_price' => 76500,
                'stock' => 50,
                'weight_grams' => 5000,
                'is_featured' => true,
                'is_promo' => true,
                'description' => 'Beras pilihan asli Cianjur Pandan Wangi. Pulen, wangi alami, tanpa pemutih dan tanpa pengawet.',
                'images' => [
                    '/storage/products/beras_pandan_wangi_5kg.jpg'
                ]
            ],
            [
                'category_id' => $c1,
                'name' => 'Gula Pasir Gulaku Premium 1kg',
                'price' => 18000,
                'discount_percent' => 0,
                'discount_price' => null,
                'stock' => 75,
                'weight_grams' => 1000,
                'is_featured' => true,
                'is_promo' => false,
                'description' => 'Gula tebu murni kemasan 1kg. Putih, bersih, manis alami untuk masakan dan minuman.',
                'images' => [
                    '/storage/products/gula_gulaku_1kg.jpg'
                ]
            ],
            [
                'category_id' => $c1,
                'name' => 'Telur Ayam Negeri Segar 1kg (16 Butir)',
                'price' => 29500,
                'discount_percent' => 5,
                'discount_price' => 28000,
                'stock' => 30,
                'weight_grams' => 1000,
                'is_featured' => true,
                'is_promo' => true,
                'description' => 'Telur ayam negeri berkualitas tinggi, cangkang tebal, segar dari peternakan lokal.',
                'images' => [
                    '/storage/products/telur_ayam_1kg.jpg'
                ]
            ],
            [
                'category_id' => $c1,
                'name' => 'Indomie Goreng Spesial (1 Dus / 40 Pcs)',
                'price' => 115000,
                'discount_percent' => 12,
                'discount_price' => 101200,
                'stock' => 25,
                'weight_grams' => 3400,
                'is_featured' => true,
                'is_promo' => true,
                'description' => 'Indomie Goreng Spesial kemasan 1 dus isi 40 bungkus. Mie instan favorit keluarga Indonesia.',
                'images' => [
                    '/storage/products/indomie_goreng_dus.jpg'
                ]
            ],

            // Minyak & Bumbu
            [
                'category_id' => $c2,
                'name' => 'Minyak Goreng Bimoli Pouch 2 Liter',
                'price' => 39500,
                'discount_percent' => 8,
                'discount_price' => 36340,
                'stock' => 45,
                'weight_grams' => 2000,
                'is_featured' => true,
                'is_promo' => true,
                'description' => 'Minyak goreng kelapa sawit olahan pilihan murni. Hasil gorengan lebih garing dan krispi.',
                'images' => [
                    '/storage/products/minyak_bimoli_2l.jpg'
                ]
            ],
            [
                'category_id' => $c2,
                'name' => 'Kecap Manis Bango Botol 550ml',
                'price' => 24000,
                'discount_percent' => 0,
                'discount_price' => null,
                'stock' => 60,
                'weight_grams' => 550,
                'is_featured' => false,
                'is_promo' => false,
                'description' => 'Kecap manis dari kedelai hitam pilihan. Kental, gurih, cocok untuk olahan tumisan dan bakar.',
                'images' => [
                    '/storage/products/kecap_bango_550ml.jpg'
                ]
            ],
            [
                'category_id' => $c2,
                'name' => 'Saus Sambal ABC Extra Pedas Botol 335ml',
                'price' => 14500,
                'discount_percent' => 0,
                'discount_price' => null,
                'stock' => 50,
                'weight_grams' => 335,
                'is_featured' => false,
                'is_promo' => false,
                'description' => 'Saus sambal ekstra pedas terbuat dari cabai segar pilihan. Nikmat dipadukan dengan camilan.',
                'images' => [
                    '/storage/products/saus_abc_335ml.jpg'
                ]
            ],

            // Minuman & Susu
            [
                'category_id' => $c3,
                'name' => 'Susu UHT Ultra Milk Full Cream 1000ml',
                'price' => 19800,
                'discount_percent' => 5,
                'discount_price' => 18810,
                'stock' => 40,
                'weight_grams' => 1000,
                'is_featured' => true,
                'is_promo' => true,
                'description' => 'Susu sapi segar UHT rasa Full Cream murni. Kaya kalsium dan nutrisi harian anak & dewasa.',
                'images' => [
                    '/storage/products/susu_ultramilk_1l.jpg'
                ]
            ],
            [
                'category_id' => $c3,
                'name' => 'Kopi Kapal Api Spesial Mix (Box 10 Sachet x 25g)',
                'price' => 16000,
                'discount_percent' => 0,
                'discount_price' => null,
                'stock' => 80,
                'weight_grams' => 250,
                'is_featured' => false,
                'is_promo' => false,
                'description' => 'Kopi bubuk instan plus gula khas Kapal Api. Aroma mantap, nikmat diminum hangat.',
                'images' => [
                    '/storage/products/kopi_kapal_api.jpg'
                ]
            ],
            [
                'category_id' => $c3,
                'name' => 'Teh Celup Sosro Original Box (isi 30 sachet)',
                'price' => 8900,
                'discount_percent' => 0,
                'discount_price' => null,
                'stock' => 90,
                'weight_grams' => 100,
                'is_featured' => false,
                'is_promo' => false,
                'description' => 'Teh celup harum melati khas Sosro. Praktis diseduh untuk keluarga.',
                'images' => [
                    '/storage/products/teh_sosro_box.jpg'
                ]
            ],

            // Camilan & Snack
            [
                'category_id' => $c4,
                'name' => 'Biskuit Khong Guan Red Assorted Tin 1600g',
                'price' => 108000,
                'discount_percent' => 15,
                'discount_price' => 91800,
                'stock' => 15,
                'weight_grams' => 1600,
                'is_featured' => true,
                'is_promo' => true,
                'description' => 'Biskuit aneka rasa kemasan kaleng merah legen. Cocok untuk acara keluarga & hari raya.',
                'images' => [
                    '/storage/products/biskuit_khongguan.jpg'
                ]
            ],
            [
                'category_id' => $c4,
                'name' => 'Chitato Sapi Panggang 68g',
                'price' => 11800,
                'discount_percent' => 0,
                'discount_price' => null,
                'stock' => 70,
                'weight_grams' => 68,
                'is_featured' => false,
                'is_promo' => false,
                'description' => 'Keripik kentang gelombang dengan bumbu sapi panggang krispi & gurih.',
                'images' => [
                    '/storage/products/chitato_sapi_panggang.jpg'
                ]
            ],

            // Sabun & Kebersihan
            [
                'category_id' => $c5,
                'name' => 'Deterjen Rinso Anti Noda Powder 770g',
                'price' => 24800,
                'discount_percent' => 10,
                'discount_price' => 22320,
                'stock' => 35,
                'weight_grams' => 770,
                'is_featured' => true,
                'is_promo' => true,
                'description' => 'Deterjen bubuk hilangkan noda bandel hanya 1x kucek. Pakaian wangi segar seharian.',
                'images' => [
                    '/storage/products/deterjen_rinso_770g.jpg'
                ]
            ],
            [
                'category_id' => $c5,
                'name' => 'Sunlight Cuci Piring Jeruk Nipis 755ml',
                'price' => 16500,
                'discount_percent' => 0,
                'discount_price' => null,
                'stock' => 50,
                'weight_grams' => 755,
                'is_featured' => false,
                'is_promo' => false,
                'description' => 'Cairan pencuci piring ekstrak jeruk nipis murni. Bersihkan lemak membandel dengan cepat.',
                'images' => [
                    '/storage/products/sunlight_755ml.jpg'
                ]
            ],

            // Perawatan Diri
            [
                'category_id' => $c6,
                'name' => 'Sabun Mandi Lifebuoy Total 10 Body Wash Refill 400ml',
                'price' => 22000,
                'discount_percent' => 15,
                'discount_price' => 18700,
                'stock' => 40,
                'weight_grams' => 400,
                'is_featured' => false,
                'is_promo' => true,
                'description' => 'Sabun mandi cair perlindungan dari kuman dan kotoran. Kulit segar dan sehat.',
                'images' => [
                    '/storage/products/sabun_lifebuoy_400ml.jpg'
                ]
            ],
            [
                'category_id' => $c6,
                'name' => 'Shampoo Pantene Anti Lepek 290ml',
                'price' => 39500,
                'discount_percent' => 20,
                'discount_price' => 31600,
                'stock' => 25,
                'weight_grams' => 290,
                'is_featured' => true,
                'is_promo' => true,
                'description' => 'Sampo penguat akar rambut anti lepek. Rambut mengembang indah dan harum.',
                'images' => [
                    '/storage/products/shampoo_pantene_290ml.png'
                ]
            ],
        ];

        foreach ($products as $pData) {
            $imgs = $pData['images'];
            unset($pData['images']);

            $pData['slug'] = Str::slug($pData['name']);
            $product = Product::create($pData);

            foreach ($imgs as $idx => $imgPath) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $imgPath,
                    'is_primary' => ($idx === 0),
                ]);
            }
        }
    }
}
