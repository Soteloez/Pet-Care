@extends('layouts.app')

@section('content')

<div class="mb-10">
    <h1 class="text-3xl font-bold text-slate-900 flex items-center gap-2">
        Mis Favoritos ❤️
    </h1>
</div>

{{-- SI NO HAY FAVORITOS --}}
@if ($favorites->isEmpty())
    <div class="bg-white rounded-2xl shadow p-10 text-center">

        <div class="flex justify-center mb-6">
            <div class="w-24 h-24 rounded-full bg-pink-100 flex items-center justify-center text-5xl text-pink-500">
                💗
            </div>
        </div>

        <h2 class="text-2xl font-bold text-slate-800 mb-2">
            Aún no tienes productos en favoritos
        </h2>

        <p class="text-slate-500 mb-6">
            Guarda productos que te gustan para verlos más tarde.
        </p>

        <a href="{{ route('catalog') }}"
           class="inline-block bg-pink-600 hover:bg-pink-700 text-white text-lg font-semibold px-8 py-3 rounded-xl shadow transition">
            Ir al catálogo
        </a>

    </div>
@endif

{{-- LISTA DE FAVORITOS --}}
@if (!$favorites->isEmpty())

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

    @foreach ($favorites as $favorite)
        @php
            $product = $favorite->product ?? null;
        @endphp

        @if (!$product)
            @continue
        @endif

        <div class="bg-white p-5 rounded-2xl shadow hover:shadow-lg transition flex flex-col">

            {{-- Imagen --}}
            <img src="{{ $product->image_url ? asset($product->image_url) : 'https://placehold.co/600x400' }}"
                 class="w-full h-64 object-cover rounded-xl mb-4 border">

            {{-- Título --}}
            <h2 class="font-bold text-lg text-slate-900 mb-1">
                {{ $product->name }}
            </h2>

            {{-- Descripción corta --}}
            <p class="text-sm text-gray-500 mb-2">
                {{ \Illuminate\Support\Str::limit($product->description, 70) }}
            </p>

            {{-- Precio + Oferta --}}
            <div class="mb-2">
                @if ($product->sale_price)
                    <span class="text-xl font-bold text-purple-600">
                        ${{ number_format($product->sale_price, 2) }}
                    </span>
                    <span class="line-through text-gray-400 ml-2 text-sm">
                        ${{ number_format($product->price, 2) }}
                    </span>
                @else
                    <span class="text-xl font-bold text-pink-600">
                        ${{ number_format($product->price, 2) }}
                    </span>
                @endif
            </div>

            {{-- Botones --}}
            <div class="mt-auto pt-4 flex items-center justify-between">

                {{-- Ver en catálogo (filtra por categoría si tiene) --}}
                <a
                    href="{{ $product->main_category
                            ? route('catalog', ['main' => $product->main_category])
                            : route('catalog') }}"
                    class="text-sm px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white">
                    Ver en catálogo
                </a>

                {{-- Quitar de favoritos --}}
                <form action="{{ route('favorites.remove', $product->id) }}" method="POST">
                    @csrf
                    <button
                        class="text-red-500 hover:text-red-700 text-2xl transition transform hover:scale-125"
                        title="Quitar de favoritos">
                        💔
                    </button>
                </form>

            </div>
        </div>
    @endforeach

</div>

@endif

@endsection
