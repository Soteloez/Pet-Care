@extends('layouts.app')

@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Mis pedidos</h1>
        <p class="text-sm text-slate-500">
            Aquí puedes ver el estado de todas tus compras en PetCare.
        </p>
    </div>
</div>

@if($orders->isEmpty())
    <div class="bg-white rounded-2xl shadow p-6 text-center text-slate-500">
        Aún no tienes pedidos realizados 🐾
    </div>
@else
    <div class="space-y-4">
        @foreach($orders as $order)
            <div class="bg-white rounded-2xl shadow p-5 
                        flex flex-col md:flex-row md:items-center 
                        md:justify-between gap-4">

                {{-- ID y fecha --}}
                <div>
                    <p class="text-xs uppercase tracking-wide text-slate-400">
                        Pedido
                    </p>
                    <p class="font-semibold text-slate-900">
                        #{{ $order->id }}
                    </p>
                    <p class="text-xs text-slate-400 mt-1">
                        {{ $order->created_at?->format('d/m/Y H:i') }}
                    </p>
                </div>

                {{-- Total --}}
                <div class="md:text-center">
                    <p class="text-xs uppercase tracking-wide text-slate-400">
                        Total
                    </p>
                    <p class="font-semibold text-pink-600">
                        S/. {{ number_format($order->total ?? 0, 2) }}
                    </p>
                </div>

                {{-- Estado --}}
                <div class="md:text-center">
                    <p class="text-xs uppercase tracking-wide text-slate-400">
                        Estado
                    </p>

                    @php
                        $status = $order->status ?? 'pending';

                        $statusColors = [
                            'pending'   => 'bg-yellow-100 text-yellow-700',
                            'shipping'  => 'bg-blue-100 text-blue-700',
                            'delivered' => 'bg-emerald-100 text-emerald-700',
                        ];

                        $class = $statusColors[$status] ?? 'bg-slate-100 text-slate-700';
                        $labels = [
                            'pending'   => 'Pendiente',
                            'shipping'  => 'En camino',
                            'delivered' => 'Entregado',
                        ];
                        $label = $labels[$status] ?? ucfirst($status);
                    @endphp

                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium {{ $class }}">
                        {{ $label }}
                    </span>
                </div>

            </div>
        @endforeach
    </div>
@endif

@endsection
