<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // LISTA DE TODOS LOS PEDIDOS PARA ADMIN
    public function index()
    {
        $orders = Order::with(['user', 'products'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.orders.index', compact('orders'));
    }

    // ACTUALIZAR ESTADO DEL PEDIDO
   
public function updateStatus(Request $request, $id)
{
    // 1. Validar que venga un estado válido
    $request->validate([
        'status' => 'required|in:pending,shipping,delivered',
    ]);

    // 2. Buscar el pedido
    $order = Order::findOrFail($id);

    // 3. Actualizar solo el status
    $order->status = $request->input('status');
    $order->save();

    // 4. Volver a la lista con mensaje
    return redirect()
        ->route('admin.orders.index')
        ->with('success', 'Estado del pedido actualizado correctamente.');
}
}
