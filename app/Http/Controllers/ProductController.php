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

        return view('index', compact('latestProducts', 'pillars'));
    }

    // Menampilkan semua produk/katalog aktif di online-shop (Lotus)
    public function catalog()
    {
        $products = Product::where('is_active', 1)->get();
        return view('product', compact('products'));
    }

    // Menampilkan semua produk dengan pillar tertentu
    public function showPillar(Pillar $pillar)
    {
        $products = $pillar->products()->where('is_active', 1)->get();

        return view('pillars.pillar', compact('products', 'pillar'));
    }

    // Menampilkan halaman produk berdasarkan ID produk
    public function show(int $id)
    {
        $product = Product::findOrFail($id);
        return view('product-detail', compact('product'));
    }

    // Menambahkan produk ke dalam keranjang yang kemudian disimpan dalam session pengguna. Jika produk sudah ada, maka jumlahnya akan bertambah
    public function addToCart(int $id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Produk berhasil dimasukkan ke keranjang!');
    }

    // Menampilkan halaman keranjang dengan mengambil data keranjang yang tersimpan di session 
    public function cart()
    {
        $cart = session()->get('cart', []);
        return view('cart', compact('cart'));
    }

    // Menghapus produk dari keranjang berdasarkan ID nya
    public function removeFromCart(int $id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->back();
    }
}
