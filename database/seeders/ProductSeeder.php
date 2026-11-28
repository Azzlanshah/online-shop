<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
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
                'image' => 'buku-atomic-habits.png',
                'pillars' => [3, 6]
            ],
            [
                'name' => 'Suplemen Vitamin C',
                'price' => 85000,
                'stock' => 50,
                'image' => 'vitamin-c.png',
                'pillars' => [1]
            ],
            [
                'name' => 'Jurnal Keuangan Harian',
                'price' => 75000,
                'stock' => 30,
                'image' => 'financial-journal.png',
                'pillars' => [2, 3]
            ],
            [
                'name' => 'Skincare Serum Glow',
                'price' => 185000,
                'stock' => 15,
                'image' => 'skincare-serum.png',
                'pillars' => [7, 10]
            ],
            [
                'name' => 'Dumbbell 5kg',
                'price' => 250000,
                'stock' => 10,
                'image' => 'dumbbell.png',
                '
            pillars' => [1]
            ],
            [
                'name' => 'Kopi Arabika Premium',
                'price' => 95000,
                'stock' => 40,
                'image' => 'arabica-coffee.png',
                'pillars' => [1, 7]
            ],
            [
                'name' => 'Buku Panduan Bisnis Startup',
                'price' => 135000,
                'stock' => 25,
                'image' => 'startup-book.png',
                'pillars' => [2, 5]
            ],
            [
                'name' => 'Lilin Aromaterapi Lavender',
                'price' => 65000,
                'stock' => 35,
                'image' => 'lavender-candle.png',
                'pillars' => [9, 6]
            ],
            [
                'name' => 'Tanaman Hias Monstera',
                'price' => 120000,
                'stock' => 12,
                'image' => 'monstera-pot.png',
                'pillars' => [9, 7]
            ],
            [
                'name' => 'Sepatu Running Pro',
                'price' => 450000,
                'stock' => 18,
                'image' => 'running-shoes.png',
                'pillars' => [1, 10]
            ],
            [
                'name' => 'E-Book Rahasia Karir Cemerlang',
                'price' => 50000,
                'stock' => 100,
                'image' => 'career-laptop.png',
                'pillars' => [5, 3]
            ],
            [
                'name' => 'Paket Kado Pasangan',
                'price' => 200000,
                'stock' => 15,
                'image' => 'couple-gift.png',
                'pillars' => [4, 8]
            ],
            [
                'name' => 'Smartwatch Fitness Tracker',
                'price' => 750000,
                'stock' => 8,
                'image' => 'smartwatch.png',
                '
            pillars' => [1, 10]
            ],
            [
                'name' => 'Parfum Unisex Signature',
                'price' => 300000,
                'stock' => 22,
                'image' => 'perfume-bottle.png',
                'pillars' => [10, 4]
            ],
            [
                'name' => 'Planner Mingguan 2026',
                'price' => 80000,
                'stock' => 60,
                'image' => 'weekly-planner.png',
                'pillars' => [8, 5]
            ],
        ];

        foreach ($products as $index => $prod) {
            $product = Product::create([
                'name' => $prod['name'],
                'slug' => Str::slug($prod['name']),
                'description' => 'Pilihan produk terbaik untuk mendukung pertumbuhan Anda di berbagai aspek kehidupan.',
                'price' => $prod['price'],
                'stock' => $prod['stock'],
                'image' => $prod['image'],
                'is_active' => 1,
                'is_trending' => $index < 4 ? 1 : 0,
                'is_best_seller' => 0,
                'is_featured' => 1,
            ]);

            $product->pillars()->attach($prod['pillars']);
        }
    }
}
