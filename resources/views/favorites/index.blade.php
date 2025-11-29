@extends('layouts.app')

@section('title', 'Mis Favoritos')

@section('content')
    <h1 class="text-3xl font-bold mb-6">Mis Favoritos ❤️</h1>

    @if($favorites->isEmpty())
        <div class="bg-white p-10 rounded-2xl shadow text-center text-gray-500">
            Aún no tienes productos en favoritos.
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($favorites as $fav)
                @php $product = $fav->product; @endphp

                <div class="bg-white rounded-2xl shadow overflow-hidden border">
                    <img src="{{ asset($product->image_url) }}"
                         class="h-48 w-full object-cover">

                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900">
                            {{ $product->name }}
                        </h3>

                        <p class="text-sm text-gray-500 mb-3">
                            {{ Str::limit($product->description, 70) }}
                        </p>

                        <p class="text-xl font-bold text-pink-600 mb-3">
                            ${{ number_format($product->price, 2) }}
                        </p>

                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <button class="w-full py-2 bg-pink-600 text-white rounded-xl hover:bg-pink-700">
                                🛒 Agregar al carrito
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
