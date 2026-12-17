<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Pillar;

class PillarController extends Controller
{
    public function index()
    {
        $pillars = Pillar::all();
        // return $pillars;
        return view('shop.pillars.index', compact('pillars'));
    }

    public function show(Pillar $pillar)
    {
        $products = $pillar->products()->where('is_active', 1)->get();

        return view('shop.pillars.show', compact('products', 'pillar'));
    }
}
