<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function checkout(Request $request)
    {
        // Tidak beli dari keranjang (otomatis jumlah produk 1 dan hanya bisa 1)
        if ($request->has('product_id')) {
            $product = Product::with('pillars')->findOrFail($request->product_id);

            $cart = [
                $product->id => [
                    "name" => $product->name,
                    "quantity" => 1, // Secara default 1
                    "price" => $product->price,
                    "image_path" => $product->image_path,
                    "pillars" => $product->pillars->map(function ($pillar) {
                        return [
                            "name" => $pillar->name,
                            "color" => $pillar->color
                        ];
                    })->toArray()
                ]
            ];

            session()->put('checkout_cart', $cart);
        } else { // Beli dari keranjang (produk bisa lebih dari 1)
            $cart = session()->get('cart', []);
            session()->put('checkout_cart', $cart);
        }

        return view('shop.checkout.index', compact('cart'));
    }

    public function store(Request $request) {
        
    }
}
