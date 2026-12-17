<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Pillar;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', 1)->get();
        return view('shop.products.index', compact('products'));
    }

    // Menampilkan halaman produk (berdasarkan slug produk)
    public function show(Product $product)
    {
        return view('shop.products.detail', compact('product'));
    }

    // Menampilkan halaman produk (berdasarkan pillar produk)
    public function showPillar(Pillar $pillar)
    {
        $products = $pillar->products()->where('is_active', 1)->get();

        return view('shop.products.show-pillar', compact('products', 'pillar'));
    }    
}
