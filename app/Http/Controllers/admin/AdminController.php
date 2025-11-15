<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'usuariosCount' => 0,
            'productosCount' => 0,
            'petsCount' => 0,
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
        return view('admin.settings');
    }
}