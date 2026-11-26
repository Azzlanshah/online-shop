<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Pillar;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Beranda dengan URL '/'
    public function home()
    {
        $latestProducts = Product::where('is_active', 1)->latest()->take(5)->get();
        $pillars = Pillar::all(); 
        
        return view('index', compact('latestProducts', 'pillars'));
    }

    // Halaman Katalog Produk dengan URL '/product'
    public function catalog()
    {
        $products = Product::where('is_active', 1)->get();
        return view('product', compact('products'));
    }

    // Halaman Filter Pilar dengan URL '/product/pillar/{slug}'
    public function showPillar(string $slug)
    {
        $pillar = Pillar::where('slug', $slug)->firstOrFail();
        $products = $pillar->products()->where('is_active', 1)->get();

        return view('pillars.' . $slug, compact('products', 'pillar'));
    }
}