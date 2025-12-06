<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Catálogo público con filtros.
     * Ruta: GET /catalogo
     */
    public function catalog(Request $request)
    {
        // Parámetros que llegan desde el front
        $main   = $request->get('main');    // comida, juguetes, accesorios, higiene, todos
        $animal = $request->get('animal');  // perro, gato, otros
        $edad   = $request->get('edad');    // cachorro, adulto
        $peso   = $request->get('peso');    // 1,5,10,15
        $size   = $request->get('talla') ?? $request->get('size'); // S,M,L,XL,pequeño...

        // Base de consulta
        $query = Product::query();

        // Filtrar por categoría principal (lo que guardas en main_category)
        if ($main && $main !== 'todos') {
            $query->where('main_category', $main);
        }

        // Filtros extra según lo que llegue
        if ($animal) {
            $query->where('animal', $animal);
        }

        if ($edad) {
            $query->where('edad', $edad);
        }

        if ($peso) {
            $query->where('peso', $peso);
        }

        if ($size) {
            $query->where('size', $size);
        }

        // Paginación
        $products = $query->paginate(12)->withQueryString();

        return view('catalog.index', compact(
            'products',
            'main',
            'animal',
            'edad',
            'peso',
            'size'
        ));
    }
}
