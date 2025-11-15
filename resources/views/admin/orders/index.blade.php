@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-6">Mis Pedidos</h1>

@foreach($orders as $order)
<div class="bg-white shadow rounded-xl p-6 mb-6">

    <div class="flex justify-between mb-4">
        <h2 class="font-bold text-lg">Pedido #{{ $order->id }}</h2>

        {{-- Etiqueta de estado en español --}}
        @if($order->status === 'pendiente')
            <span class="px-3 py-1 rounded-lg text-white bg-yellow-500">Pendiente</span>
        @elseif($order->status === 'pagado')
            <span class="px-3 py-1 rounded-lg text-white bg-blue-600">Pagado</span>
        @elseif($order->status === 'enviado')
            <span class="px-3 py-1 rounded-lg text-white bg-purple-600">Enviado</span>
        @elseif($order->status === 'entregado')
            <span class="px-3 py-1 rounded-lg text-white bg-green-600">Entregado</span>
        @elseif($order->status === 'cancelado')
            <span class="px-3 py-1 rounded-lg text-white bg-red-600">Cancelado</span>
        @else
            <span class="px-3 py-1 rounded-lg bg-gray-500 text-white">Desconocido</span>
        @endif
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
        Total: ${{ number_format($order->total, 2) }}
    </p>

    <button class="px-4 py-1 bg-red-500 text-white rounded-lg hover:bg-red-600">
        Eliminar Pedido
    </button>
</div>
@endforeach

@endsection
