<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    // LISTA DE FAVORITOS
    public function index()
    {
        $favorites = Favorite::with('product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('favorites.index', compact('favorites'));
    }

    // AGREGAR / QUITAR FAVORITO PERO SIN REDIRIGIR
    public function toggle(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $userId    = Auth::id();
        $productId = $request->product_id;

        $favorite = Favorite::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($favorite) {
            // Si ya está, se elimina
            $favorite->delete();
        } else {
            // Si no está, se agrega
            Favorite::create([
                'user_id'    => $userId,
                'product_id' => $productId,
            ]);
        }

        // 👈 IMPORTANTE: NO REDIRIGE A FAVORITOS
        return back();
    }
}
