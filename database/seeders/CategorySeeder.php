<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Sembako & Bahan Pokok',
                'icon' => 'fa-wheat-awn',
                'image' => 'https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=600&q=80',
                'description' => 'Beras, Telur, Gula Pasir, Terigu dan kebutuhan pokok sehari-hari.'
            ],
            [
                'name' => 'Minyak & Bumbu Dapur',
                'icon' => 'fa-bottle-droplet',
                'image' => 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?auto=format&fit=crop&w=600&q=80',
                'description' => 'Minyak goreng, kecap, saus, garam, dan racikan bumbu penyedap masakan.'
            ],
            [
                'name' => 'Minuman & Susu',
                'icon' => 'fa-glass-water',
                'image' => 'https://images.unsplash.com/photo-1527661591475-527312dd65f5?auto=format&fit=crop&w=600&q=80',
                'description' => 'Susu segar UHT, kopi instan, teh celup, sirup, dan teh kemasan.'
            ],
            [
                'name' => 'Camilan & Snack',
                'icon' => 'fa-cookie-bite',
                'image' => 'https://images.unsplash.com/photo-1621939514649-280e2ee25f60?auto=format&fit=crop&w=600&q=80',
                'description' => 'Keripik, biskuit kaleng, cokelat, krupuk, dan makanan ringan segar.'
            ],
            [
                'name' => 'Sabun & Kebersihan',
                'icon' => 'fa-soap',
                'image' => 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=600&q=80',
                'description' => 'Deterjen pakaian, pembersih lantai, sabun cuci piring, dan cairan disinfektan.'
            ],
            [
                'name' => 'Perawatan Diri',
                'icon' => 'fa-pump-soap',
                'image' => 'https://images.unsplash.com/photo-1556228720-195a672e8a03?auto=format&fit=crop&w=600&q=80',
                'description' => 'Sabun mandi, shampo, pasta gigi, pembersih wajah, dan perlengkapan mandi.'
            ],
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'icon' => $cat['icon'],
                'image' => $cat['image'],
                'description' => $cat['description'],
            ]);
        }
    }
}
