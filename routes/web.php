<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// BERANDA/HOME/HALAMAN UTAMA
Route::get('/', [ProductController::class, 'home']);

// BERANDA/HOME/HALAMAN UTAMA | END

// PRODUK
Route::get('/product', [ProductController::class, 'catalog']);

// Pillar
Route::get('/product/pillar/{pillar:slug}', [ProductController::class, 'showPillar']);

Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.detail');

// PRODUK | END

// CART/KERANJANG
Route::get('/cart', [ProductController::class, 'cart']);
Route::post('/cart/add/{id}', [ProductController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/remove/{id}', [ProductController::class, 'removeFromCart'])->name('cart.remove');

// CART/KERANJANG | END

// ABOUT US
Route::get('/about-us', function () {
    return view('about-us');
});

// ABOUT US | END

// KONTAK
Route::get('/contact', function () {
    return view('contact');
});

// KIRIM PESAN KE EMAIL KU
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');

// KONTAK | END