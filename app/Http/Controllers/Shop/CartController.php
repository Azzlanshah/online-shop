<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function cart()
    {
        $cart = session()->get('cart', []);
        return view('shop.cart.index', compact('cart'));
    }

    public function addToCart(string $id)
    {
        $product = Product::with('pillars')->findOrFail($id);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image_path" => $product->image_path,
                "pillars" => $product->pillars->map(function ($pillar) {
                    return [
                        "name" => $pillar->name,
                        "color" => $pillar->color
                    ];
                })->toArray()
            ];
        }

        session()->put('cart', $cart);

        $totalItem = 0;
        foreach ($cart as $c) {
            $totalItem += $c['quantity'];
        }

        return response()->json(
            [
                'success' => true,
                'message' => 'Produk berhasil dimasukkan ke keranjang!',
                'cart_count' => $totalItem
            ]
        );
    }

    public function removeFromCart(string $id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->back();
    }

    public function updateQuantity(Request $request, string $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0'
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            if ($request->quantity == 0) {
                unset($cart[$id]);
            } else {
                $cart[$id]['quantity'] = $request->quantity;
            }

            // Menyimpan perubahan cart ke session
            session()->put('cart', $cart);
        }

        return redirect()->back();
    }
}
