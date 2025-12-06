@extends('layouts.app')

@section('content')

<div class="mb-10">
    <h1 class="text-3xl font-bold text-slate-900">Mis pedidos</h1>
    <p class="text-sm text-slate-500 mt-1">
        Revisa el estado de tus compras y el progreso de envío.
    </p>
</div>

@if($orders->isEmpty())
    <div class="bg-white rounded-2xl shadow p-10 text-center text-slate-500">
        <p class="text-lg">Aún no tienes pedidos realizados 🐾</p>
    </div>
@else
    <div class="space-y-6">

        @foreach ($orders as $order)

        <div class="bg-white rounded-2xl shadow-md border border-slate-200 p-6 hover:shadow-lg transition-all">

            {{-- ENCABEZADO BONITO --}}
            <div class="flex items-center justify-between mb-4">
                
                {{-- Ícono + Número --}}
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center text-xl">
                        📦
                    </div>

                    <div>
                        <p class="text-xs tracking-wide uppercase text-slate-400">Pedido</p>
                        <p class="text-xl font-bold text-slate-900">
                            #{{ str_pad($loop->iteration, 3, '0', STR_PAD_LEFT) }}
                        </p>
                    </div>
                </div>

                {{-- Fecha --}}
                <div class="text-right">
                    <p class="text-xs tracking-wide uppercase text-slate-400">Fecha</p>
                    <p class="text-sm font-medium text-slate-700">
                        {{ $order->created_at?->format('d/m/Y - H:i') }}
                    </p>
                </div>
            </div>

            <div class="border-t border-slate-200 my-4"></div>

            {{-- CUERPO DEL PEDIDO --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                {{-- Total --}}
                <div>
                    <p class="text-xs uppercase text-slate-400">Total pagado</p>
                    <p class="text-2xl font-bold text-pink-600 mt-1">
                        S/. {{ number_format($order->total ?? 0, 2) }}
                    </p>
                </div>

                {{-- Estado --}}
                <div>
                    <p class="text-xs uppercase text-slate-400">Estado</p>

                    @php
                        $status = $order->status ?? 'pending';

                        $colors = [
                            'pending' => 'bg-yellow-100 text-yellow-700 border-yellow-300',
                            'shipping' => 'bg-blue-100 text-blue-700 border-blue-300',
                            'delivered' => 'bg-emerald-100 text-emerald-700 border-emerald-300',
                        ];

                        $labels = [
                            'pending' => 'Pendiente de revisión',
                            'shipping' => 'En camino 🚚',
                            'delivered' => 'Entregado ✔️',
                        ];
                    @endphp

                    <span class="inline-block mt-2 px-4 py-1 rounded-full border text-xs font-semibold {{ $colors[$status] ?? '' }}">
                        {{ $labels[$status] }}
                    </span>
                </div>

                {{-- RESUMEN VISUAL DEL ESTADO --}}
                <div class="flex items-start gap-3">

                    @php
                        $icons = [
                            'pending'   => '🕒',
                            'shipping'  => '🚚',
                            'delivered' => '✔️',
                        ];

                        $messages = [
                            'pending'   => 'Tu pedido ha sido recibido y está en revisión.',
                            'shipping'  => 'Tu pedido está en camino hacia tu dirección.',
                            'delivered' => 'Tu pedido ha sido entregado exitosamente.',
                        ];

                        $icon = $icons[$status] ?? '📦';
                        $message = $messages[$status] ?? 'Procesando pedido...';
                    @endphp

                    <div class="text-3xl">
                        {{ $icon }}
                    </div>

                    <div>
                        <p class="text-xs uppercase text-slate-400">Resumen</p>
                        <p class="text-sm text-slate-700 leading-tight mt-1">
                            {{ $message }}
                        </p>
                    </div>
                </div>

            </div>

        </div>

        @endforeach

    </div>
@endif

@endsection
