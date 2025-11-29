<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // 1) MOSTRAR DIRECCIÓN
    public function address()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Tu carrito está vacío.');
        }

        return view('checkout.address', compact('cart'));
    }

    // 2) GUARDAR DIRECCIÓN Y MANDAR A PAGO
    public function storeAddress(Request $request)
    {
        $data = $request->validate([
            'shipping_method' => 'required|in:home,store',
            'name' => 'required|string',
            'phone' => 'required|string',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'zip' => 'nullable|string',
        ]);

        if ($data['shipping_method'] === 'store') {
            $data['address'] = null;
            $data['city'] = null;
            $data['zip'] = null;
        }

        session(['checkout_address' => $data]);

        return redirect()->route('checkout.payment');
    }

    // 3) MOSTRAR PAGO
    public function payment()
    {
        if (!session()->has('checkout_address')) {
            return redirect()->route('checkout.address');
        }

        $cart = session('cart', []);

        return view('checkout.payment', compact('cart'));
    }

    // 4) CONFIRMAR PEDIDO
    public function confirm(Request $request)
    {
        if (!session()->has('checkout_address')) {
            return redirect()->route('checkout.address');
        }

        $cart = session('cart', []);
        $address = session('checkout_address');

        $total = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $cart));

        $order = Order::create([
            'user_id'      => Auth::id(),
            'total_amount' => $total,
            'status'       => 'pending', // 🔴 AQUÍ: estado inicial
            'shipping_info'=> json_encode($address),
        ]);

        foreach ($cart as $id => $item) {
            OrderProduct::create([
                'order_id'  => $order->id,
                'product_id'=> $id,
                'quantity'  => $item['quantity'],
                'price'     => $item['price'],
            ]);
        }

        // limpiar
        session()->forget(['cart', 'checkout_address']);

        return redirect()->route('orders.index')->with('success', 'Pedido realizado correctamente.');
    }

    // 5) LISTA DE PEDIDOS DEL USUARIO
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('products')
            ->latest()
            ->get();

        foreach ($orders as $order) {
            $order->total = $order->products->sum(fn($p) =>
                $p->pivot->quantity * $p->pivot->price
            );
        }

        return view('user.orders.index', compact('orders'));
    }
}
