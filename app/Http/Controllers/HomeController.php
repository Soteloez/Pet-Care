<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::all();

        // Usuario no logueado
        if (!Auth::check()) {
            return view('home', compact('products'));
        }

        $user = Auth::user();

        // Admin
        if (str_ends_with($user->email, '@petcare.com')) {
            return redirect()->route('admin.dashboard');
        }

        // Usuario normal
        return view('home', compact('products'));
    }
}