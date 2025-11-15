@extends('layouts.app')

@section('content')

@php
    $subtotal = 0;
    foreach ($cart as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }
    $shipping = 5.99;
    $total = $subtotal + $shipping;
@endphp


<h1 class="text-3xl font-bold mb-6">Método de Pago</h1>

<form action="{{ route('checkout.confirm') }}" method="POST">
    @csrf

    <!-- MÉTODOS DE PAGO -->
    <div class="bg-white shadow rounded-xl p-6">
        <h2 class="font-semibold text-lg mb-4">Método de Pago</h2>

        <div class="space-y-3">

            <!-- TARJETA -->
            <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                <input type="radio" name="payment_method" value="card" class="mr-3"
                       onchange="togglePayment('card')" required>
                💳 Tarjeta de Crédito/Débito
            </label>

            <!-- EFECTIVO -->
            <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                <input type="radio" name="payment_method" value="cash" class="mr-3"
                       onchange="togglePayment('cash')">
                🟩 Pago en Efectivo
            </label>

            <!-- TRANSFERENCIA -->
            <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50">
                <input type="radio" name="payment_method" value="transfer" class="mr-3"
                       onchange="togglePayment('transfer')">
                🏦 Transferencia Bancaria
            </label>

        </div>
    </div>


    <!-- BLOQUES OCULTOS SEGÚN MÉTODO -->

    {{-- TARJETA --}}
    <div id="pay-card" class="hidden mt-6 p-5 border rounded-xl bg-gray-50">
        <h3 class="font-bold mb-4">💳 Datos de la Tarjeta</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <input type="text" placeholder="Número de tarjeta"
                   class="border p-3 rounded-lg" />

            <input type="text" placeholder="Nombre en la tarjeta"
                   class="border p-3 rounded-lg" />

            <input type="text" placeholder="MM/AA"
                   class="border p-3 rounded-lg" />

            <input type="text" placeholder="CVV"
                   class="border p-3 rounded-lg" />
        </div>
    </div>


    {{-- EFECTIVO --}}
    <div id="pay-cash" class="hidden mt-6 p-5 border rounded-xl bg-green-50">
        <h3 class="font-bold mb-3">🟩 Pago en Efectivo</h3>

        <ul class="list-disc ml-4 text-gray-700 space-y-1">
            <li>Ten el monto exacto o cambio disponible</li>
            <li>El repartidor te entregará factura</li>
            <li>Solo billetes en buen estado</li>
        </ul>

        <p class="font-bold mt-4 text-green-700 text-lg">
            Total a pagar: ${{ number_format($total, 2) }}
        </p>
    </div>


    {{-- TRANSFERENCIA --}}
    <div id="pay-transfer" class="hidden mt-6 p-5 border rounded-xl bg-blue-50">
        <h3 class="font-bold mb-3">🏦 Transferencia Bancaria</h3>

        <p class="text-gray-700">Realiza la transferencia al siguiente número de cuenta:</p>

        <p class="font-bold mt-3">• Banco BCP – Cuenta: 123-45678910-0-12</p>

        <p class="text-sm text-gray-600 mt-3">
            Tu pedido se procesará en cuanto envíes el comprobante.
        </p>
    </div>


    <!-- RESUMEN FINAL -->
    <div class="mt-8 bg-white rounded-xl shadow p-6">
        <div class="flex justify-between text-gray-600 mb-2">
            <span>Subtotal</span>
            <span>${{ number_format($subtotal, 2) }}</span>
        </div>

        <div class="flex justify-between text-gray-600 mb-2">
            <span>Envío</span>
            <span>${{ number_format($shipping, 2) }}</span>
        </div>

        <hr class="my-3">

        <div class="flex justify-between text-xl font-bold">
            <span>Total a Pagar</span>
            <span>${{ number_format($total, 2) }}</span>
        </div>

        <button
            class="w-full mt-6 py-3 text-white font-semibold rounded-xl text-lg
                   bg-gradient-to-r from-purple-600 to-pink-600
                   hover:from-purple-700 hover:to-pink-700
                   shadow-lg transition">
            Confirmar Pedido
        </button>
    </div>

</form>


<!-- ARA MOSTRAR/OCULTAR BLOQUES -->
<script>
function togglePayment(method) {
    let sections = ['card', 'cash', 'transfer'];

    sections.forEach(s => {
        document.getElementById(`pay-${s}`).classList.add('hidden');
    });

    document.getElementById(`pay-${method}`).classList.remove('hidden');
}
</script>

@endsection
