@extends('admin.layout')

@section('content')

<h1 class="text-3xl font-bold mb-6">Nuevo Producto</h1>

@if ($errors->any())
    <div class="mb-4 bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @csrf

    {{-- NOMBRE --}}
    <div class="md:col-span-2">
        <label class="block text-sm font-semibold mb-1">Nombre del producto</label>
        <input type="text" name="name" class="w-full border rounded-lg px-3 py-2" required>
    </div>

    {{-- PRECIO --}}
    <div>
        <label class="block text-sm font-semibold mb-1">Precio</label>
        <input type="number" step="0.01" name="price" class="w-full border rounded-lg px-3 py-2" required>
    </div>

    {{-- PRECIO OFERTA --}}
    <div>
        <label class="block text-sm font-semibold mb-1">Precio oferta (opcional)</label>
        <input type="number" step="0.01" name="sale_price" class="w-full border rounded-lg px-3 py-2">
    </div>

    {{-- STOCK --}}
    <div>
        <label class="block text-sm font-semibold mb-1">Stock</label>
        <input type="number" name="stock" class="w-full border rounded-lg px-3 py-2" required>
    </div>

    {{-- CATEGORÍA --}}
    <div>
        <label class="block text-sm font-semibold mb-1">Categoría</label>
        <select name="main_category" id="main_category" class="w-full border rounded-lg px-3 py-2">
            <option value="comida">Comida</option>
            <option value="juguetes">Juguetes</option>
            <option value="accesorios">Accesorios</option>
            <option value="higiene">Higiene</option>
        </select>
    </div>

    {{-- ANIMAL --}}
    <div id="animal_box">
        <label class="block text-sm font-semibold mb-1">Animal</label>
        <select name="animal" class="w-full border rounded-lg px-3 py-2">
            <option value="">-- Seleccionar --</option>
            <option value="perro">Perro</option>
            <option value="gato">Gato</option>
            <option value="otros">Otros</option>
        </select>
    </div>

    {{-- EDAD --}}
    <div id="edad_box" class="hidden">
        <label class="block text-sm font-semibold mb-1">Edad</label>
        <select name="edad" class="w-full border rounded-lg px-3 py-2">
            <option value="">-- Seleccionar --</option>
            <option value="cachorro">Cachorro</option>
            <option value="adulto">Adulto</option>
        </select>
    </div>

    {{-- PESO --}}
    <div id="peso_box" class="hidden">
        <label class="block text-sm font-semibold mb-1">Peso (kg)</label>
        <select name="peso" class="w-full border rounded-lg px-3 py-2">
            <option value="">-- Seleccionar --</option>
            <option value="1">1 kg</option>
            <option value="5">5 kg</option>
            <option value="10">10 kg</option>
            <option value="15">15 kg</option>
        </select>
    </div>

    {{-- TALLA / TAMAÑO --}}
    <div id="size_box" class="hidden">
        <label class="block text-sm font-semibold mb-1">Talla / Tamaño</label>
        <select name="size" class="w-full border rounded-lg px-3 py-2">
            <option value="">-- Seleccionar --</option>
            <option value="XS">XS</option>
            <option value="S">S</option>
            <option value="M">M</option>
            <option value="L">L</option>
            <option value="XL">XL</option>

            <option value="pequeno">Pequeño</option>
            <option value="mediano">Mediano</option>
            <option value="grande">Grande</option>
        </select>
    </div>

    {{-- IMAGEN --}}
    <div class="md:col-span-2">
        <label class="block text-sm font-semibold mb-1">Imagen</label>
        <input type="file" name="image" class="w-full border rounded-lg px-3 py-2">
    </div>

    {{-- SCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const mainSelect = document.getElementById('main_category');
            const edadBox    = document.getElementById('edad_box');
            const pesoBox    = document.getElementById('peso_box');
            const sizeBox    = document.getElementById('size_box');

            function update() {
                edadBox.classList.add('hidden');
                pesoBox.classList.add('hidden');
                sizeBox.classList.add('hidden');

                if (mainSelect.value === 'comida') {
                    edadBox.classList.remove('hidden');
                    pesoBox.classList.remove('hidden');
                }

                if (mainSelect.value === 'juguetes' || mainSelect.value === 'accesorios') {
                    sizeBox.classList.remove('hidden');
                }
            }

            mainSelect.addEventListener('change', update);
            update();
        });
    </script>

    <div class="md:col-span-2 flex justify-end">
        <button class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700">Guardar</button>
    </div>

</form>

@endsection
