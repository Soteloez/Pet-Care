<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // =============================
    // MOSTRAR CARRITO
    // =============================
    public function index()
    {
        $cart = session()->get('cart', []);

        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        return view('user.cart.index', compact('cart', 'total'));
    }

    // =============================
    // AGREGAR PRODUCTO AL CARRITO
    // =============================
    public function add(Request $request, Product $product)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            // Si ya existe, aumentar cantidad
            $cart[$product->id]['quantity']++;
        } else {
            // Si no existe, agregar
            $cart[$product->id] = [
                'name'     => $product->name,
                'price'    => $product->sale_price ?? $product->price,
                'image'    => $product->image_url,
                'quantity' => 1,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Producto agregado al carrito');
    }

    // =============================
    // ACTUALIZAR CANTIDAD
    // =============================
    public function update(Request $request, Product $product)
    {
        $cart = session()->get('cart', []);

        if (!isset($cart[$product->id])) {
            return back();
        }

        if ($request->action === 'plus') {
            $cart[$product->id]['quantity']++;
        }

        if ($request->action === 'minus' && $cart[$product->id]['quantity'] > 1) {
            $cart[$product->id]['quantity']--;
        }

        session()->put('cart', $cart);

        return back();
    }

    // =============================
    // ELIMINAR PRODUCTO
    // =============================
    public function remove(Product $product)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            unset($cart[$product->id]);
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Producto eliminado del carrito');
    }
}
