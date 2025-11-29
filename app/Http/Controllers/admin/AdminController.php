<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Pet;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'usersCount'    => User::count(),
            'productsCount' => Product::count(),
            'petsCount'     => Pet::count(),
        ]);
    }

    public function products()
    {
        return view('admin.products');
    }

    public function pets()
    {
        return view('admin.pets');
    }

    public function users()
    {
        return view('admin.users');
    }

    public function settings()
    {
        return view('admin.setting');
    }
}
