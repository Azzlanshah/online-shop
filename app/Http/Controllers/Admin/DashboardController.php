<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard.index');
    }

    public function products()
    {
        // return Product::all();
        return view('admin.dashboard.products', [
            'products' => Product::all()
        ]);
    }

    public function tambahProduct()
    {
        // return Product::all();
        return view('admin.dashboard.tambah-product', [
            'products' => Product::all()
        ]);
    }

    public function pillars()
    {
        return view('admin.dashboard.pillars');
    }

    public function orders()
    {
        return view('admin.dashboard.orders');
    }

    public function orderDetail()
    {
        return view('admin.dashboard.order-detail');
    }

    public function customers()
    {
        return view('admin.dashboard.customers');
    }

    public function settings()
    {
        return view('admin.dashboard.settings');
    }
}
