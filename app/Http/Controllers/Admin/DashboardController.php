<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard.index');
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
