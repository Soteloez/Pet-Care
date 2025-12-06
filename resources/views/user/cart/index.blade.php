@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold text-slate-900 mb-8">Carrito de Compras</h1>

{{-- SI EL CARRITO ESTÁ VACÍO --}}
@if (count($cart) == 0)

    <div class="text-center my-20">

        <div class="flex justify-center mb-6">
            <div class="w-24 h-24 rounded-full bg-pink-100 flex items-center justify-center text-5xl text-pink-500">
                🛒
            </div>
        </div>

        <h2 class="text-2xl font-bold text-slate-800 mb-2">
            Tu carrito está vacío
        </h2>

        <p class="text-slate-500 mb-6">
            Aún no añadiste productos. ¡Explora el catálogo para encontrar lo mejor para tu mascota!
        </p>

        <a href="{{ route('catalog') }}"
           class="inline-block bg-pink-600 hover:bg-pink-700 text-white text-lg font-semibold px-8 py-3 rounded-xl shadow-md transition">
            Ir al catálogo
        </a>

    </div>

@endif


{{-- LISTA DE PRODUCTOS --}}
@if (count($cart) > 0)
<div class="space-y-5">

    @foreach ($cart as $id => $item)
        <div class="flex items-center gap-5 bg-white p-5 rounded-2xl shadow hover:shadow-lg transition">

            {{-- Imagen --}}
            <img src="{{ asset($item['image']) }}"
                 class="w-24 h-24 rounded-xl object-cover border">

            {{-- Info --}}
            <div class="flex-1">
                <h2 class="font-semibold text-lg text-slate-900">{{ $item['name'] }}</h2>
                <p class="text-pink-600 font-bold text-xl mt-1">
                    S/. {{ number_format($item['price'], 2) }}
                </p>
            </div>

            {{-- Cantidad --}}
            <form action="{{ route('cart.update', $id) }}" method="POST"
                  class="flex items-center gap-2">
                @csrf

                <button name="action" value="minus"
                        class="px-3 py-1 bg-slate-200 hover:bg-slate-300 rounded-lg font-bold">
                    -
                </button>

                <span class="px-4 font-semibold text-slate-800">
                    {{ $item['quantity'] }}
                </span>

                <button name="action" value="plus"
                        class="px-3 py-1 bg-slate-200 hover:bg-slate-300 rounded-lg font-bold">
                    +
                </button>
            </form>

            {{-- Eliminar --}}
            <form action="{{ route('cart.remove', $id) }}" method="POST">
                @csrf
                <button class="text-red-600 hover:text-red-800 text-2xl">
                    🗑
                </button>
            </form>

        </div>
    @endforeach

</div>
@endif


{{-- TOTAL + BOTÓN DE PAGO --}}
@if(count($cart) > 0)
    <div class="mt-10 bg-white shadow p-6 rounded-2xl">

        {{-- Total --}}
        <div class="text-right mb-5">
            <p class="text-2xl font-bold text-pink-600">
                Total: S/. {{ number_format($total, 2) }}
            </p>
        </div>

        {{-- Botón pagar --}}
        <form action="{{ route('checkout.address') }}" method="GET">
            <button
                class="w-full py-3 text-white font-semibold rounded-xl
                       bg-pink-600 hover:bg-pink-700 shadow-[0_0_14px_rgba(255,0,150,0.6)]
                       transition text-lg">
                ⚡ Realizar Pedido
            </button>
        </form>

    </div>
@endif

@endsection
