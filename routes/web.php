<?php

use Illuminate\Support\Facades\Route;

// SHOP
use App\Http\Controllers\Shop\CartController;
use App\Http\Controllers\Shop\CheckoutController;
use App\Http\Controllers\Shop\ContactController;
use App\Http\Controllers\Shop\PageController;
use App\Http\Controllers\Shop\ProductController;

// AUTH
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// USER
use App\Http\Controllers\User\DashboardController as UserDashboardController;

// ADMIN
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;



/*
|--------------------------------------------------------------------------
| Public Pages — Home, About, Contact
|--------------------------------------------------------------------------
*/

Route::controller(PageController::class)->group(function () {
    Route::get('/',           'home')->name('home');
    Route::get('/home',       'home')->name('home');
    Route::get('/about-us',   'aboutUs')->name('about-us');
});

Route::controller(ContactController::class)
    ->prefix('contact')
    ->name('contact.')
    ->group(function () {
        Route::get('/',        'contact')->name('index');
        Route::post('/send',   'contactSend')->name('send');
    });



/*
|--------------------------------------------------------------------------
| Shop — Products, Cart, Checkout
|--------------------------------------------------------------------------
*/

Route::controller(ProductController::class)
    ->prefix('products')
    ->name('products.')
    ->group(function () {
        Route::get('/',                     'catalog')->name('catalog');
        Route::get('/pillar/{pillar:slug}', 'showPillar')->name('pillar');
        Route::get('/{product:slug}',       'showProduct')->name('detail');
    });

Route::controller(CartController::class)
    ->prefix('cart')
    ->name('cart.')
    ->group(function () {
        Route::get('/',               'cart')->name('index');
        Route::post('/add/{id}',      'addToCart')->name('add');
        Route::post('/remove/{id}',   'removeFromCart')->name('remove');
        Route::post('/quantity/{id}', 'updateQuantity')->name('quantity');
    });

Route::controller(CheckoutController::class)
    ->prefix('checkout')
    ->name('checkout.')
    ->group(function () {
        Route::get('/',  'checkout')->name('index');
        Route::post('/', 'store')->name('store');
    });



/*
|--------------------------------------------------------------------------
| Authentication — Login, Register, Logout
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::controller(RegisterController::class)
        ->name('register.')
        ->group(function () {
            Route::get('/register',  'index')->name('index');
            Route::post('/register', 'store')->name('store');
        });

    Route::controller(LoginController::class)
        ->name('login.')
        ->group(function () {
            Route::get('/login',  'index')->name('index');
            Route::post('/login', 'authenticate')->name('authenticate');
        });
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});



/*
|--------------------------------------------------------------------------
| User
|--------------------------------------------------------------------------
*/

Route::prefix('user/dashboard')
    ->name('user.')
    ->middleware('auth')
    ->controller(UserDashboardController::class)
    ->group(function () {
        Route::get('/',          'index')->name('dashboard');
        Route::get('/orders',    'orders')->name('orders');
        Route::get('/wishlists', 'wishlists')->name('wishlists');
        Route::get('/settings',  'settings')->name('settings');
    });



/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::prefix('admin/dashboard')
    ->name('admin.')
    ->middleware(['auth', 'isAdmin'])
    ->controller(AdminDashboardController::class)
    ->group(function () {
        Route::get('/',                        'index')->name('dashboard');
        Route::get('/products',                'products')->name('products');
        Route::get('/products/tambah-product', 'tambahProduct')->name('products.create');
        Route::get('/pillars',                 'pillars')->name('pillars');
        Route::get('/orders',                  'orders')->name('orders');
        Route::get('/orders/detail',           'orderDetail')->name('orders.detail');
        Route::get('/customers',               'customers')->name('customers');
        Route::get('/settings',                'settings')->name('settings');
    });



/*
|--------------------------------------------------------------------------
| Local Only — Testing
|--------------------------------------------------------------------------
*/

if (app()->environment('local')) {
    Route::prefix('tests')->name('tests.')->group(function () {
        Route::get('/user-dashboard', function () {
            return view('tests.user-dashboard');
        })->name('user-dashboard');

        Route::get('/admin-dashboard', function () {
            return view('tests.admin-dashboard');
        })->name('admin-dashboard');
    });
}
