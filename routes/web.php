<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

// BERANDA/HOME/HALAMAN UTAMA
Route::get('/', [ProductController::class, 'home']);

// BERANDA/HOME/HALAMAN UTAMA | END

// PRODUK
Route::get('/product', [ProductController::class, 'catalog'])->name('product.catalog');
Route::get('/product/{product:slug}', [ProductController::class, 'showProduct'])->name('product.detail');
Route::get('/product/pillar/{pillar:slug}', [ProductController::class, 'showPillar'])->name('product.pillar'); // PILLAR

// Cart
Route::get('/cart', [ProductController::class, 'cart'])->name('cart');
Route::post('/cart/add/{id}', [ProductController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/remove/{id}', [ProductController::class, 'removeFromCart'])->name('cart.remove');
Route::post('/cart/quantity/{id}', [ProductController::class, 'updateQuantity'])->name('cart.quantity');

// Checkout
Route::get('/checkout', [ProductController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [ProductController::class, 'checkout']);


// PRODUK | END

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

Route::get('/vue-test', function () {
    return view('vue-test');
});

Route::get('/login', [LoginController::class, 'index']);

Route::get('/register', [RegisterController::class, 'index']);
Route::post('/register', [RegisterController::class, 'store']);