@extends('admin.layout')

@section('content')

<h1 class="text-3xl font-bold mb-6">Pedidos (Admin)</h1>

@if(session('success'))
    <div class="p-3 bg-green-100 text-green-700 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

@foreach($orders as $order)
    <div class="bg-white shadow rounded-xl p-6 mb-6">

        {{-- CABECERA DEL PEDIDO --}}
        <div class="flex justify-between items-center mb-4">
            <h2 class="font-bold text-lg">
                Pedido #{{ $order->id }} — {{ $order->user->name }}
            </h2>

            {{-- ETIQUETA DE ESTADO ACTUAL, SIEMPRE EN ESPAÑOL --}}
            @switch($order->status)
                @case('pending')
                    <span class="px-4 py-1 rounded-full text-white bg-yellow-500 text-sm font-semibold">
                        🟡 Pendiente
                    </span>
                    @break

                @case('shipping')
                    <span class="px-4 py-1 rounded-full text-white bg-blue-500 text-sm font-semibold">
                        🔵 En camino
                    </span>
                    @break

                @case('delivered')
                    <span class="px-4 py-1 rounded-full text-white bg-green-500 text-sm font-semibold">
                        🟢 Entregado
                    </span>
                    @break

                @default
                    <span class="px-4 py-1 rounded-full text-white bg-gray-500 text-sm font-semibold">
                        {{ $order->status }}
                    </span>
            @endswitch
        </div>

        {{-- PRODUCTOS DEL PEDIDO --}}
        @foreach ($order->products as $product)
            <div class="flex gap-4 mb-4 border-b pb-3">
                <img src="{{ asset($product->image_url) }}" class="w-20 h-20 rounded object-cover">
                <div>
                    <p class="font-semibold">{{ $product->name }}</p>
                    <p class="text-gray-500 text-sm">
                        {{ $product->pivot->quantity }} x ${{ number_format($product->pivot->price, 2) }}
                    </p>
                </div>
            </div>
        @endforeach

        <p class="text-right font-bold text-xl mb-4">
            Total: ${{ number_format($order->total_amount, 2) }}
        </p>

        {{-- BOTONES PARA CAMBIAR EL ESTADO --}}
        <div class="flex flex-wrap gap-3 mb-4">

            {{-- PENDIENTE --}}
            <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                @csrf
                <input type="hidden" name="status" value="pending">
                <button
                    class="px-4 py-2 rounded-lg text-sm font-semibold
                    {{ $order->status === 'pending'
                        ? 'bg-yellow-500 text-white'
                        : 'bg-yellow-100 text-yellow-700 hover:bg-yellow-200' }}">
                    🟡 Pendiente
                </button>
            </form>

            {{-- EN CAMINO (shipping) --}}
            <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                @csrf
                <input type="hidden" name="status" value="shipping">
                <button
                    class="px-4 py-2 rounded-lg text-sm font-semibold
                    {{ $order->status === 'shipping'
                        ? 'bg-blue-500 text-white'
                        : 'bg-blue-100 text-blue-700 hover:bg-blue-200' }}">
                    🔵 En camino
                </button>
            </form>

            {{-- ENTREGADO --}}
            <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                @csrf
                <input type="hidden" name="status" value="delivered">
                <button
                    class="px-4 py-2 rounded-lg text-sm font-semibold
                    {{ $order->status === 'delivered'
                        ? 'bg-green-500 text-white'
                        : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                    🟢 Entregado
                </button>
            </form>

        </div>

        {{-- ELIMINAR PEDIDO --}}
        <form action="{{ route('admin.orders.destroy', $order) }}" method="POST">
            @csrf
            @method('DELETE')
            <button onclick="return confirm('¿Eliminar este pedido?')"
                class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 text-sm font-semibold">
                🗑️ Eliminar Pedido
            </button>
        </form>

    </div>
@endforeach

@endsection
