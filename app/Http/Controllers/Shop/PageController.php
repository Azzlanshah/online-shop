<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Pillar;

class PageController extends Controller
{
    public function home()
    {
        $latestProducts = Product::where('is_active', 1)->latest()->take(5)->get();
        $pillars = Pillar::all();

        return view('shop.home', compact('latestProducts', 'pillars'));
    }

    public function aboutUs()
    {
        return view('pages.about-us');
    }
}
