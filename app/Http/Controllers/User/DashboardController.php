<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('user.dashboard.index');
    }

    public function orders()
    {
        return view('user.dashboard.orders');
    }

    public function wishlists()
    {
        return view('user.dashboard.wishlists');
    }

    public function settings()
    {
        return view('user.dashboard.settings');
    }
}
