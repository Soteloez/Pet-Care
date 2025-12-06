@extends('admin.layout')

@section('content')

<h1 class="text-3xl font-bold mb-6">Pedidos (Admin)</h1>

@if(session('success'))
    <div class="p-3 bg-green-100 text-green-700 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

@foreach($orders as $order)
    <div class="bg-white shadow rounded-xl p-6 mb-10">

        {{-- CABECERA --}}
        <div class="flex justify-between items-center mb-4">
            <h2 class="font-bold text-lg">
                Pedido #{{ $order->id }} — {{ $order->user->name }}
            </h2>

            @switch($order->status)
                @case('pending')
                    <span class="px-4 py-1 rounded-full text-sm font-semibold bg-yellow-200 text-yellow-800">Pendiente</span>
                    @break
                @case('shipping')
                    <span class="px-4 py-1 rounded-full text-sm font-semibold bg-blue-200 text-blue-800">En camino</span>
                    @break
                @case('delivered')
                    <span class="px-4 py-1 rounded-full text-sm font-semibold bg-green-200 text-green-800">Entregado</span>
                    @break
            @endswitch
        </div>

        {{-- PRODUCTOS --}}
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

        {{-- TOTAL --}}
        <p class="text-right font-bold text-xl mb-6">
            Total: ${{ number_format($order->total_amount, 2) }}
        </p>

        {{-- BOTONES DE ESTADO --}}
        <div class="flex flex-wrap gap-3 mb-6">

            {{-- PENDIENTE --}}
            <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="status" value="pending">
                <button type="button"
                        onclick="openStatusModal(this.form, 'Pendiente')"
                        class="px-5 py-2.5 rounded-full text-sm font-semibold shadow"
                        style="background-color:{{ $order->status==='pending'?'#d97706':'#fcd34d' }};
                               color:{{ $order->status==='pending'?'white':'#92400e' }};
                               border:2px solid {{ $order->status==='pending'?'#b45309':'#f59e0b' }};">
                    Pendiente
                </button>
            </form>

            {{-- EN CAMINO --}}
            <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="status" value="shipping">
                <button type="button"
                        onclick="openStatusModal(this.form, 'En camino')"
                        class="px-5 py-2.5 rounded-full text-sm font-semibold shadow"
                        style="background-color:{{ $order->status==='shipping'?'#2563eb':'#93c5fd' }};
                               color:{{ $order->status==='shipping'?'white':'#1e3a8a' }};
                               border:2px solid {{ $order->status==='shipping'?'#1d4ed8':'#60a5fa' }};">
                    En camino
                </button>
            </form>

            {{-- ENTREGADO --}}
            <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="status" value="delivered">
                <button type="button"
                        onclick="openStatusModal(this.form, 'Entregado')"
                        class="px-5 py-2.5 rounded-full text-sm font-semibold shadow"
                        style="background-color:{{ $order->status==='delivered'?'#16a34a':'#86efac' }};
                               color:{{ $order->status==='delivered'?'white':'#166534' }};
                               border:2px solid {{ $order->status==='delivered'?'#15803d':'#4ade80' }};">
                    Entregado
                </button>
            </form>
        </div>

        {{-- BOTÓN ELIMINAR --}}
        <button type="button"
                onclick="openDeleteModal('{{ $order->id }}')"
                class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 text-sm font-semibold">
            🗑️ Eliminar Pedido
        </button>

        {{-- FORMULARIO DELETE INVISIBLE --}}
        <form id="delete-form-{{ $order->id }}"
              action="{{ route('admin.orders.destroy', $order) }}"
              method="POST"
              class="hidden">
            @csrf
            @method('DELETE')
        </form>

    </div>
@endforeach



{{-- ================== MODAL ESTADO ================== --}}
<div id="modalEstado"
     class="fixed inset-0 bg-black/30 backdrop-blur-sm hidden items-center justify-center z-50">

    <div class="bg-white rounded-xl p-6 w-full max-w-md shadow-xl animate-fade">
        <h2 class="text-xl font-bold mb-3">Confirmar cambio</h2>
        <p class="text-gray-600 mb-6">
            ¿Seguro que deseas cambiar el estado del pedido a
            <span id="modalEstadoNombre" class="font-semibold"></span>?
        </p>

        <div class="flex justify-end gap-3">
            <button onclick="closeStatusModal()"
                    class="px-4 py-2 rounded-lg border bg-gray-100 text-gray-700 hover:bg-gray-200">
                Cancelar
            </button>

            <button id="modalConfirmarBtn"
                    class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                Aceptar
            </button>
        </div>
    </div>
</div>



{{-- ================== MODAL ELIMINAR ================== --}}
<div id="modalEliminar"
     class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-[99999]">

    <div class="bg-white rounded-xl p-8 w-full max-w-md shadow-2xl animate-fade">

        <h2 class="text-xl font-bold text-gray-900 mb-5">
            Eliminar pedido
        </h2>

        <p class="text-gray-600 mb-10 leading-relaxed">
            ¿Seguro que deseas eliminar este pedido?<br>
            Esta acción no se puede deshacer.
        </p>

        <div class="flex justify-end gap-4">

            <button onclick="closeDeleteModal()"
                class="px-5 py-2.5 rounded-lg border bg-gray-100 text-gray-700 hover:bg-gray-200">
                Cancelar
            </button>

            {{-- ⭐ BOTÓN ELIMINAR 100% FUNCIONAL --}}
            <button id="modalDeleteBtn"
                style="
                    padding: 10px 24px;
                    border-radius: 0.5rem;
                    background-color: #dc2626;
                    color: white;
                    font-weight: 600;
                    border: none;
                    cursor: pointer;
                    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
                ">
                Eliminar
            </button>

        </div>
    </div>
</div>



{{-- ================== SCRIPTS ================== --}}
<script>
    let formSeleccionado = null;
    let deleteForm = null;

    function openStatusModal(form, estadoNombre) {
        formSeleccionado = form;
        document.getElementById('modalEstadoNombre').textContent = estadoNombre;
        document.getElementById('modalEstado').classList.remove('hidden');
        document.getElementById('modalEstado').classList.add('flex');
    }

    function closeStatusModal() {
        document.getElementById('modalEstado').classList.add('hidden');
        document.getElementById('modalEstado').classList.remove('flex');
    }

    document.getElementById('modalConfirmarBtn').onclick = function () {
        if (formSeleccionado) formSeleccionado.submit();
    };

    function openDeleteModal(orderId) {
        deleteForm = document.getElementById('delete-form-' + orderId);
        document.getElementById('modalEliminar').classList.remove('hidden');
        document.getElementById('modalEliminar').classList.add('flex');
    }

    function closeDeleteModal() {
        document.getElementById('modalEliminar').classList.add('hidden');
        document.getElementById('modalEliminar').classList.remove('flex');
    }

    document.getElementById('modalDeleteBtn').onclick = function () {
        if (deleteForm) deleteForm.submit();
    };
</script>


<style>
    @keyframes fade {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade { animation: fade .25s ease-out; }
</style>

@endsection