<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Pillar;

class ProductController extends Controller
{
    // PRODUK
    public function catalog()
    {
        $products = Product::where('is_active', 1)->get();
        return view('shop.products.catalog', compact('products'));
    }

    // Menampilkan halaman produk (berdasarkan slug produk)
    public function showProduct(Product $product)
    {
        return view('shop.products.detail', compact('product'));
    }

    // Pillar
    public function showPillar(Pillar $pillar)
    {
        $products = $pillar->products()->where('is_active', 1)->get();

        return view('shop.products.pillar', compact('products', 'pillar'));
    }

    // PRODUK | END



    // KERANJANG 
    

    // KERANJANG | END



    // BELI
    
}
