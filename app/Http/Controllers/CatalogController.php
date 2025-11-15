<?php

namespace App\Http\Controllers;

use App\Models\Product;

class CatalogController extends Controller
{
    public function index()
    {
        $products = Product::all(); // ← vienes de la tabla products
        return view('catalog.index', compact('products'));
    }
}