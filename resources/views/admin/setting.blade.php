@extends('admin.layout')

@section('content')

<h1 class="text-3xl font-bold mb-6">Configuración</h1>

<p class="text-gray-600 mb-6">
    Aquí el administrador puede definir los parámetros generales de la tienda PetCare.
    (Para la demo estos datos son solo de ejemplo, pero la vista ya está lista para
    conectarse a la base de datos en una siguiente iteración.)
</p>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- DATOS DE LA TIENDA --}}
    <div class="bg-white rounded-xl shadow p-6 space-y-4">
        <h2 class="text-xl font-semibold mb-2">Datos de la tienda</h2>

        <div>
            <label class="block text-sm font-medium mb-1">Nombre de la tienda</label>
            <input type="text" class="w-full border rounded-lg px-3 py-2"
                   value="PetCare Online">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Correo de contacto</label>
            <input type="email" class="w-full border rounded-lg px-3 py-2"
                   value="contacto@petcare.com">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
                <label class="block text-sm font-medium mb-1">Teléfono / WhatsApp</label>
                <input type="text" class="w-full border rounded-lg px-3 py-2"
                       value="+51 999 999 999">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Ciudad</label>
                <input type="text" class="w-full border rounded-lg px-3 py-2"
                       value="Lima, Perú">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Horario de atención</label>
            <input type="text" class="w-full border rounded-lg px-3 py-2"
                   value="Lun a Sáb de 9:00 a 18:00">
        </div>
    </div>

    {{-- PREFERENCIAS DE PEDIDOS --}}
    <div class="bg-white rounded-xl shadow p-6 space-y-4">
        <h2 class="text-xl font-semibold mb-2">Preferencias de pedidos</h2>

        <div>
            <label class="block text-sm font-medium mb-1">Estado inicial del pedido</label>
            <select class="w-full border rounded-lg px-3 py-2">
                <option selected>Pendiente</option>
                <option>En camino</option>
                <option>Entregado</option>
            </select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
                <label class="block text-sm font-medium mb-1">Tiempo estimado de entrega</label>
                <input type="text" class="w-full border rounded-lg px-3 py-2"
                       value="1 - 3 días hábiles">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Costo de envío base (S/)</label>
                <input type="number" class="w-full border rounded-lg px-3 py-2"
                       value="10">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Mínimo para envío gratis (S/)</label>
            <input type="number" class="w-full border rounded-lg px-3 py-2"
                   value="150">
        </div>
    </div>

    {{-- CATÁLOGO --}}
    <div class="bg-white rounded-xl shadow p-6 space-y-4">
        <h2 class="text-xl font-semibold mb-2">Catálogo</h2>

        <div class="flex items-center gap-2">
            <input id="show-out-of-stock" type="checkbox" class="h-4 w-4" checked>
            <label for="show-out-of-stock" class="text-sm">
                Mostrar productos sin stock en el catálogo
            </label>
        </div>

        <div class="flex items-center gap-2">
            <input id="limit-quantity" type="checkbox" class="h-4 w-4">
            <label for="limit-quantity" class="text-sm">
                Limitar a 5 unidades por producto por pedido
            </label>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Productos por página</label>
            <select class="w-full border rounded-lg px-3 py-2">
                <option>6</option>
                <option selected>9</option>
                <option>12</option>
            </select>
        </div>
    </div>

    {{-- NOTIFICACIONES --}}
    <div class="bg-white rounded-xl shadow p-6 space-y-4">
        <h2 class="text-xl font-semibold mb-2">Notificaciones</h2>

        <div class="flex items-center gap-2">
            <input id="notify-client" type="checkbox" class="h-4 w-4" checked>
            <label for="notify-client" class="text-sm">
                Notificar al cliente por correo cuando cambie el estado del pedido
            </label>
        </div>

        <div class="flex items-center gap-2">
            <input id="notify-admin" type="checkbox" class="h-4 w-4" checked>
            <label for="notify-admin" class="text-sm">
                Notificar al administrador cuando se registre un nuevo pedido
            </label>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Correo para alertas internas</label>
            <input type="email" class="w-full border rounded-lg px-3 py-2"
                   value="admin@petcare.com">
        </div>
    </div>

</div>

<div class="mt-6 flex justify-end">
    <button
        class="px-6 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700">
        Guardar cambios (demo)
    </button>
</div>

@endsection
