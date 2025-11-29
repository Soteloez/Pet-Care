@extends('layouts.app')

@section('content')

    {{-- HERO BANNER --}}
    <div class="relative overflow-hidden rounded-lg h-48 bg-gradient-to-r from-green-600 via-emerald-600 to-lime-500 p-6 text-white shadow-lg mb-8">
        <div class="flex items-center gap-2 mb-2">
            <span class="text-sm font-semibold bg-white/20 text-white py-1 px-3 rounded-full">
                ☘️ Ofertas Especiales
            </span>
        </div>

        <h2 class="text-3xl font-bold mb-1">
            ¡Nuevos Productos!
        </h2>

        <p class="opacity-90 mb-4">Lo mejor para el cuidado de tu mascota</p>

        <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
    </div>

    {{-- OFERTAS DESTACADAS --}}
    <h3 class="text-2xl font-bold mb-4 text-gray-800 flex items-center gap-2">
        ❤️ Ofertas Destacadas
    </h3>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($products as $product)
            @php
                $isFavorited = auth()->check() && $product->isFavoritedBy(auth()->user());
            @endphp

            <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100 transition hover:shadow-xl">

                {{-- IMAGEN --}}
                <div class="relative h-64 w-full overflow-hidden">
                    <img src="{{ $product->image_url ? asset($product->image_url) : 'https://placehold.co/600x400' }}"
                        class="w-full h-full object-cover">

                    {{-- FAVORITO --}}
                    @auth
                        <form action="{{ route('favorites.toggle') }}" method="POST"
                              class="absolute top-3 right-3">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <button type="submit"
                                    class="bg-white/90 hover:bg-white p-2 rounded-full shadow transition">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="w-6 h-6 {{ $isFavorited ? 'text-red-500' : 'text-gray-600' }}"
                                     viewBox="0 0 24 24"
                                     fill="{{ $isFavorited ? 'currentColor' : 'none' }}"
                                     stroke="currentColor"
                                     stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M4.318 6.318a4.5 4.5 0 016.364 0L12 7.636l1.318-1.318a4.5 4.5 0 116.364 6.364L12 21.364l-7.682-7.682a4.5 4.5 0 010-6.364z"/>
                                </svg>
                            </button>
                        </form>
                    @endauth
                </div>

                {{-- CONTENIDO --}}
                <div class="p-4">
                    <span class="inline-block text-xs bg-purple-600 text-white px-3 py-1 rounded-full mb-2">
                        {{ $product->category->name ?? 'Sin categoría' }}
                    </span>

                    <h2 class="text-lg font-semibold text-gray-900">
                        {{ $product->name }}
                    </h2>

                    <p class="text-sm text-gray-500">
                        {{ Str::limit($product->description, 60) }}
                    </p>

                    <div class="flex items-center gap-1 mt-2 text-yellow-500 text-sm">
                        ⭐ 4.5
                    </div>

                    <div class="mt-3">
                        @if ($product->sale_price)
                            <span class="text-xl font-bold text-purple-600">${{ $product->sale_price }}</span>
                            <span class="line-through text-gray-400 ml-2">${{ $product->price }}</span>
                        @else
                            <span class="text-xl font-bold text-gray-900">${{ $product->price }}</span>
                        @endif
                    </div>

                    <div class="mt-4 flex justify-end">
                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <button class="flex items-center gap-2 px-4 py-2 bg-pink-600 text-white rounded-lg hover:bg-pink-700 shadow">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                     viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.293 1.293a1 1 0 00.707 1.707H17m0 0a2 2 0 110 4 2 2 0 010-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                Agregar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-gray-700 col-span-3">No hay productos destacados por el momento.</p>
        @endforelse
    </div>

@endsection
