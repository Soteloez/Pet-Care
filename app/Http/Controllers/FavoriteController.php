<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    /**
     * Listar favoritos del usuario.
     */
    public function index()
    {
        $favorites = Favorite::with('product')
            ->where('user_id', auth()->id())
            ->get();

        return view('favorites.index', compact('favorites'));
    }

    /**
     * Agregar / quitar (toggle) favorito desde el corazón del catálogo.
     */
    public function toggle(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $favorite = Favorite::where('user_id', auth()->id())
            ->where('product_id', $data['product_id'])
            ->first();

        if ($favorite) {
            // Si ya existe, lo quitamos
            $favorite->delete();
        } else {
            // Si no existe, lo creamos
            Favorite::create([
                'user_id'    => auth()->id(),
                'product_id' => $data['product_id'],
            ]);
        }

        return back();
    }

    /**
     * Eliminar un producto de la lista de favoritos.
     */
    public function remove($productId)
    {
        $favorite = Favorite::where('user_id', auth()->id())
            ->where('product_id', $productId)
            ->first();

        if ($favorite) {
            $favorite->delete();
        }

        return redirect()
            ->route('favorites.index')
            ->with('success', 'Producto eliminado de favoritos.');
    }
}
