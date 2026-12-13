<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Pillar;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'name' => 'Buku Atomic Habits',
                'price' => 150000,
                'stock' => 20,
                'pillars' => ['knowledge', 'mindset', 'purpose', 'style']
            ],
            [
                'name' => 'Suplemen Vitamin C',
                'price' => 85000,
                'stock' => 50,
                'pillars' => ['health']
            ],
            [
                'name' => 'Jurnal Keuangan Harian',
                'price' => 75000,
                'stock' => 30,
                'pillars' => ['finance', 'knowledge']
            ],
            [
                'name' => 'Skincare Serum Glow',
                'price' => 185000,
                'stock' => 15,
                'pillars' => ['lifestyle', 'style']
            ],
            [
                'name' => 'Dumbbell 5kg',
                'price' => 250000,
                'stock' => 10,
                'pillars' => ['health']
            ],
            [
                'name' => 'Kopi Arabika Premium',
                'price' => 95000,
                'stock' => 40,
                'pillars' => ['health', 'lifestyle']
            ],
            [
                'name' => 'Buku Panduan Bisnis Startup',
                'price' => 135000,
                'stock' => 25,
                'pillars' => ['finance', 'career']
            ],
            [
                'name' => 'Lilin Aromaterapi Lavender',
                'price' => 65000,
                'stock' => 35,
                'pillars' => ['home', 'mindset']
            ],
            [
                'name' => 'Tanaman Hias Monstera',
                'price' => 120000,
                'stock' => 12,
                'pillars' => ['home', 'lifestyle']
            ],
            [
                'name' => 'Sepatu Running Pro',
                'price' => 450000,
                'stock' => 18,
                'pillars' => ['health', 'style']
            ],
            [
                'name' => 'E-Book Rahasia Karir Cemerlang',
                'price' => 50000,
                'stock' => 100,
                'pillars' => ['career', 'knowledge']
            ],
            [
                'name' => 'Paket Kado Pasangan',
                'price' => 200000,
                'stock' => 15,
                'pillars' => ['relationship', 'purpose']
            ],
            [
                'name' => 'Smartwatch Fitness Tracker',
                'price' => 750000,
                'stock' => 8,
                'pillars' => ['health', 'style']
            ],
            [
                'name' => 'Parfum Unisex Signature',
                'price' => 300000,
                'stock' => 22,
                'pillars' => ['style', 'relationship']
            ],
            [
                'name' => 'Planner Mingguan 2026',
                'price' => 80000,
                'stock' => 60,
                'pillars' => ['purpose', 'career']
            ],
        ];

        foreach ($products as $index => $prod) {
            $slug = Str::slug($prod['name']);

            $product = Product::create([
                'name' => $prod['name'],
                'slug' => $slug,
                'description' => 'Pilihan produk terbaik untuk mendukung pertumbuhan Anda di berbagai aspek kehidupan.',
                'price' => $prod['price'],
                'stock' => $prod['stock'],
                'image_path' => $slug . '.png',
                'is_active' => 1,
                'is_trending' => $index < 4 ? 1 : 0,
                'is_best_seller' => 0,
                'is_featured' => 1,
            ]);

            foreach ($prod['pillars'] as $pillarSlug) {
                $pillar = Pillar::where('slug', $pillarSlug)->firstOrFail();

                $product->pillars()->attach($pillar->id);
            }
        }
    }
}