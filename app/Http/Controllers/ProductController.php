<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Pillar;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Menampilkan halaman home dengan membawa data 5 produk terbaru
    public function home()
    {
        $latestProducts = Product::where('is_active', 1)->latest()->take(5)->get();
        $pillars = Pillar::all();

        return view('home', compact('latestProducts', 'pillars'));
    }

    // PRODUK
    // Menampilkan semua produk/katalog aktif di online-shop (Lotus)
    public function catalog()
    {
        $products = Product::where('is_active', 1)->get();
        return view('products.catalog', compact('products'));
    }

    // Menampilkan halaman produk (berdasarkan slug produk)
    public function showProduct(Product $product)
    {
        return view('products.detail', compact('product'));
    }

    // Pillar
    // Menampilkan semua produk (berdasarkan pillar tertentu)
    public function showPillar(Pillar $pillar)
    {
        $products = $pillar->products()->where('is_active', 1)->get();

        return view('products.pillar', compact('products', 'pillar'));
    }
    // PRODUK | END



    // KERANJANG
    // Menampilkan halaman keranjang dengan mengambil data keranjang yang tersimpan di session 
    public function cart()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    // TAMBAH PRODUK ke keranjang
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
                "image" => $product->image,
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

    // HAPUS PRODUK dari keranjang
    public function removeFromCart(string $id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->back();
    }

    // PERBARUI JUMLAH PRODUK di keranjang
    public function updateQuantity(Request $request, string $id)
    {
        // Harus ada isinya, harus bilangan bulat, minimal angka 0 (tidak boleh minus)
        $request->validate([
            'quantity' => 'required|integer|min:0'
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            // Hapus produk jika jumlah/quantity bernilai 0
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

    // KERANJANG | END



    // BELI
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
                    "image" => $product->image,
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

        return view('checkout.index', compact('cart'));
    }
}
