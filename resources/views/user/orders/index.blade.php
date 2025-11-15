@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-6">Mis Pedidos</h1>

@foreach($orders as $order)
<div class="bg-white shadow rounded-xl p-6 mb-6">

    <div class="flex justify-between mb-4">
        <h2 class="font-bold text-lg">Pedido #{{ $order->id }}</h2>
        <span class="px-3 py-1 rounded-lg text-white
            @if($order->status == 'pending') bg-yellow-500
            @elseif($order->status == 'paid') bg-blue-600
            @elseif($order->status == 'shipped') bg-purple-600
            @elseif($order->status == 'delivered') bg-green-600
            @else bg-red-600 @endif">
            {{ ucfirst($order->status) }}
        </span>
    </div>

    @foreach ($order->products as $product)
    <div class="flex gap-4 mb-4 border-b pb-3">
        <img src="{{ asset($product->image_url) }}" class="w-20 h-20 rounded object-cover">
        <div>
            <p class="font-semibold">{{ $product->name }}</p>
            <p class="text-gray-500 text-sm">
                {{ $product->pivot->quantity }} x ${{ $product->pivot->price }}
            </p>
        </div>
    </div>
    @endforeach

    <p class="text-right font-bold text-xl">
        Total: ${{ $order->total_amount }}
    </p>

</div>
@endforeach

@endsection
