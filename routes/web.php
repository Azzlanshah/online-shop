<?php

use Illuminate\Support\Facades\Route;

// SHOP
use App\Http\Controllers\Shop\ContactController;
use App\Http\Controllers\Shop\PageController;
use App\Http\Controllers\Shop\CartController as ShopCartController;
use App\Http\Controllers\Shop\CheckoutController as ShopCheckoutController;
use App\Http\Controllers\Shop\ProductController as ShopProductController;
use App\Http\Controllers\Shop\PillarController as ShopPillarController;

// AUTH
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// USER
use App\Http\Controllers\User\DashboardController as UserDashboardController;

// ADMIN
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;

/*
|--------------------------------------------------------------------------
| Public Pages — Home, About, Contact
|--------------------------------------------------------------------------
*/

Route::controller(PageController::class)
    ->group(function () {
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

Route::prefix('products')
    ->name('products.')
    ->group(function () {
        Route::controller(ShopProductController::class)->group(function () {
            Route::get('/',                       'index')->name('index');
            Route::get('/{product:slug}',         'show')->name('show');
            Route::get('/pillar/{pillar:slug}',   'showPillar')->name('showPillar');
        });
    });

Route::prefix('pillars')
    ->name('pillars.')
    ->group(function () {
        Route::controller(ShopPillarController::class)->group(function () {
            Route::get('/',   'index')->name('index');
        });
    });

Route::controller(ShopCartController::class)
    ->prefix('cart')
    ->name('cart.')
    ->group(function () {
        Route::get('/',               'index')->name('index');
        Route::post('/add/{id}',      'add')->name('add');
        Route::post('/update/{id}',   'update')->name('update');
        Route::post('/remove/{id}',   'remove')->name('remove');
    });

Route::controller(ShopCheckoutController::class)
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

Route::middleware(['auth', 'isAdmin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::controller(AdminDashboardController::class)->group(function () {
            Route::get('/dashboard',       'index')->name('dashboard');


            Route::get('/pillars',         'pillars')->name('pillars');
            Route::get('/orders',          'orders')->name('orders');
            Route::get('/orders/detail',   'orderDetail')->name('orders.detail');
            Route::get('/customers',       'customers')->name('customers');
            Route::get('/settings',        'settings')->name('settings');
        });


        // Route::controller(AdminProductController::class)
        //     ->prefix('products/')
        //     ->name('products.')
        //     ->group(function () {
        //         Route::get('/',                 'index')->name('index');
        //         Route::get('/create',           'create')->name('create');
        //         Route::post('',                 'store')->name('store');
        //         Route::post('/{product}',       'show')->name('show');
        //         Route::get('/{product}/edit',   'edit')->name('edit');
        //         Route::patch('/{product}',      'update')->name('update');
        //         Route::delete('/{product}',     'destroy')->name('destroy');
        //     });

        Route::resource('products', AdminProductController::class);


        // Route::controller(AdminPillarController::class)->group(function () {
        //     Route::get('/pillars',         'pillars')->name('pillars');
        // });

        // Route::controller(AdminOrderController::class)->group(function () {
        //     Route::get('/orders',          'orders')->name('orders');
        //     Route::get('/orders/detail',   'orderDetail')->name('orders.detail');
        // });

        // Route::controller(AdminCustomerController::class)->group(function () {
        //     Route::get('/customers',       'customers')->name('customers');
        // });

        // Route::controller(AdminSettingController::class)->group(function () {

        //     Route::get('/settings',        'settings')->name('settings');
        // });
    });



/*
|--------------------------------------------------------------------------
| Local Only — Testing
|--------------------------------------------------------------------------
*/

if (app()->environment('local')) {
    Route::prefix('tests')->name('tests.')->group(function () {
        Route::get('/index', function () {
            return view('tests.index');
        })->name('index');

        Route::get('/user-dashboard', function () {
            return view('tests.user-dashboard');
        })->name('user-dashboard');

        Route::get('/admin-dashboard', function () {
            return view('tests.admin-dashboard');
        })->name('admin-dashboard');
    });
}
