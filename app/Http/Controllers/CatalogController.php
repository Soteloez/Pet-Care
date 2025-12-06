<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->get('category');   // comida, juguetes, accesorios, higiene
        $animal   = $request->get('animal');     // perro, gato, otros
        $edad     = $request->get('edad');       // cachorro, adulto
        $peso     = $request->get('peso');       // 1, 5, 10, 15
        $size     = $request->get('size');       // XS, S, M, L, XL

        $query = Product::query();

        // CATEGORÍA PRINCIPAL
        if ($category) {
            $query->where('main_category', $category);
        }

        // ANIMAL
        if ($animal) {
            $query->where('animal', $animal);
        }

        // EDAD (solo para comida)
        if ($edad) {
            $query->where('edad', $edad);
        }

        // PESO (solo comida)
        if ($peso) {
            $query->where('peso', $peso);
        }

        // TALLA (solo juguetes)
        if ($size) {
            $query->where('size', $size);
        }

        $products = $query->paginate(12)->withQueryString();

        return view('catalog.index', compact(
            'products',
            'category',
            'animal',
            'edad',
            'peso',
            'size'
        ));
    }
}
    