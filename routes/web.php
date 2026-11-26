<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Beranda
Route::get('/', [ProductController::class, 'home']);

// Katalog Produk
Route::get('/product', [ProductController::class, 'catalog']);

// Pilar (Dinamis)
Route::get('/product/pillar/{slug}', [ProductController::class, 'showPillar']);

// Halaman Statis
Route::get('/about-us', function () {
    return view('about-us');
});

Route::get('/contact', function () {
    return view('contact');
});

// Action Form Kontak
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');