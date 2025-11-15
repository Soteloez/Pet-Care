@extends('layouts.app')

@section('content')

@php
    $subtotal = 0;
    foreach ($cart as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }
@endphp

<h1 class="text-3xl font-bold mb-6">Información de Entrega</h1>

<form action="{{ route('checkout.address.store') }}" method="POST">
    @csrf

    <!-- MÉTODO DE ENTREGA -->
    <div class="bg-white shadow rounded-xl p-6 mb-6">
        <h2 class="font-semibold text-lg mb-4 flex items-center gap-2">
            🚚 Método de Entrega
        </h2>

        <div class="space-y-4">

            <!-- ENTREGA A DOMICILIO -->
            <label class="flex items-center p-4 border rounded-xl cursor-pointer hover:bg-gray-50">
                <input type="radio" name="shipping_method" value="home"
                    onchange="updateShipping(5.99); toggleAddressFields('home')"
                    class="mr-3" required>

                <div>
                    <p class="font-semibold">Entrega a domicilio</p>
                    <p class="text-gray-500 text-sm">2-3 días hábiles - $5.99</p>
                </div>
            </label>

            <!-- RECOGER EN TIENDA -->
            <label class="flex items-center p-4 border rounded-xl cursor-pointer hover:bg-gray-50">
                <input type="radio" name="shipping_method" value="store"
                    onchange="updateShipping(0); toggleAddressFields('store')"
                    class="mr-3">

                <div>
                    <p class="font-semibold">Recoger en tienda</p>
                    <p class="text-gray-500 text-sm">Disponible hoy - Gratis</p>
                </div>
            </label>

        </div>
    </div>


    <!-- INFORMACIÓN DE CONTACTO -->
    <div class="bg-white shadow rounded-xl p-6 mb-6">
        <h2 class="font-semibold text-lg mb-4 flex items-center gap-2">
            📍 Información de Contacto
        </h2>

        <div class="space-y-4">

            <div>
                <label class="text-sm font-semibold">Nombre Completo *</label>
                <input type="text" name="name" required
                    class="w-full mt-1 border rounded-lg p-3 bg-gray-50"
                    placeholder="Juan Pérez">
            </div>

            <div>
                <label class="text-sm font-semibold">Teléfono *</label>
                <input type="text" name="phone" required
                    class="w-full mt-1 border rounded-lg p-3 bg-gray-50"
                    placeholder="+1 234 567 8900">
            </div>

            <!-- CAMPOS PARA ENTREGA A DOMICILIO -->
            <div id="address_fields" class="space-y-4 hidden">

                <div>
                    <label class="text-sm font-semibold">Dirección *</label>
                    <input type="text" name="address"
                        class="w-full mt-1 border rounded-lg p-3 bg-gray-50"
                        placeholder="Calle Principal 123">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-semibold">Ciudad *</label>
                        <input type="text" name="city"
                            class="w-full mt-1 border rounded-lg p-3 bg-gray-50">
                    </div>

                    <div>
                        <label class="text-sm font-semibold">Código Postal *</label>
                        <input type="text" name="zip"
                            class="w-full mt-1 border rounded-lg p-3 bg-gray-50">
                    </div>
                </div>

            </div>

        </div>
    </div>


    <!-- RESUMEN -->
    <div class="bg-white shadow rounded-xl p-6 mb-6">

        <div class="flex justify-between text-gray-600 mb-2">
            <span>Subtotal ({{ count($cart) }} productos)</span>
            <span id="subtotal">${{ number_format($subtotal, 2) }}</span>
        </div>

        <div class="flex justify-between text-gray-600 mb-2">
            <span>Envío</span>
            <span id="shipping">$0.00</span>
        </div>

        <hr class="my-3">

        <div class="flex justify-between text-xl font-bold">
            <span>Total</span>
            <span id="total">${{ number_format($subtotal, 2) }}</span>
        </div>

        <button 
            class="w-full mt-6 py-3 text-white font-semibold rounded-xl
                   bg-gradient-to-r from-purple-600 to-pink-600
                   hover:from-purple-700 hover:to-pink-700 shadow-lg text-lg">
            Continuar al Pago
        </button>
    </div>

</form>

<script>
let subtotal = {{ $subtotal }};
let shipping = 0;

function updateShipping(cost) {
    shipping = cost;

    document.getElementById('shipping').textContent = "$" + shipping.toFixed(2);
    document.getElementById('total').textContent = "$" + (subtotal + shipping).toFixed(2);
}

function toggleAddressFields(method) {
    const section = document.getElementById('address_fields');

    if (method === 'home') {
        section.classList.remove('hidden');
        document.querySelectorAll('#address_fields input').forEach(i => i.required = true);

    } else {
        section.classList.add('hidden');
        document.querySelectorAll('#address_fields input').forEach(i => i.required = false);
    }
}
</script>

@endsection
