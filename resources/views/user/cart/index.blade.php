@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-6">Carrito de Compras</h1>

@if (count($cart) == 0)
    <p class="text-gray-500">Tu carrito está vacío 🛒</p>
@endif

<div class="space-y-4">

    @foreach ($cart as $id => $item)
        <div class="flex items-center gap-4 bg-white p-4 rounded-2xl shadow">

            <img src="{{ asset($item['image']) }}" class="w-20 h-20 rounded-lg object-cover">

            <div class="flex-1">
                <h2 class="font-semibold text-gray-900">{{ $item['name'] }}</h2>
                <p class="text-purple-600 font-bold">${{ $item['price'] }}</p>
            </div>

            {{-- Cantidad --}}
            <form action="{{ route('cart.update', $id) }}" method="POST" class="flex items-center gap-2">
                @csrf

                <button name="action" value="minus" class="px-3 py-1 bg-gray-200 rounded-lg">-</button>

                <span class="px-3 font-semibold">{{ $item['quantity'] }}</span>

                <button name="action" value="plus" class="px-3 py-1 bg-gray-200 rounded-lg">+</button>
            </form>

            {{-- Eliminar --}}
            <form action="{{ route('cart.remove', $id) }}" method="POST">
                @csrf
                <button class="text-red-600 hover:text-red-800 text-xl">🗑</button>
            </form>

        </div>
    @endforeach
</div>

@if(count($cart) > 0)
    <div class="mt-6 bg-white p-6 rounded-2xl shadow font-bold text-xl">
        Total: <span class="text-purple-600">${{ number_format($total, 2) }}</span>
    </div>
@endif
@if(count($cart) > 0)
    <div class="mt-6 bg-white shadow p-6 rounded-2xl">

        <div class="text-2xl font-bold text-right text-purple-600 mb-4">
            Total: ${{ number_format($total, 2) }}
        </div>

<form action="{{ route('checkout.address') }}" method="GET">
    <button
        class="w-full py-3 text-white font-semibold rounded-xl
               bg-pink-600 hover:bg-pink-700 shadow-[0_0_12px_rgba(255,0,150,0.6)]
               transition text-lg">
        ⚡ Realizar Pedido
    </button>
</form>


    </div>
@endif

@endsection
