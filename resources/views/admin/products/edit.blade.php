@extends('admin.layout')

@section('content')

<h1 class="text-3xl font-bold mb-6">Editar Producto</h1>

{{-- ERRORES --}}
@if ($errors->any())
    <div class="mb-4 bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.products.update', $product->id) }}"
      method="POST"
      enctype="multipart/form-data"
      class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @csrf
    @method('PUT')

    {{-- NOMBRE --}}
    <div class="md:col-span-2">
        <label class="block text-sm font-semibold mb-1">Nombre del producto</label>
        <input type="text"
               name="name"
               class="w-full border rounded-lg px-3 py-2"
               value="{{ old('name', $product->name) }}"
               required>
    </div>

    {{-- PRECIO --}}
    <div>
        <label class="block text-sm font-semibold mb-1">Precio</label>
        <input type="number"
               step="0.01"
               name="price"
               class="w-full border rounded-lg px-3 py-2"
               value="{{ old('price', $product->price) }}"
               required>
    </div>

    {{-- PRECIO OFERTA (OPCIONAL) --}}
    <div>
        <label class="block text-sm font-semibold mb-1">Precio oferta (opcional)</label>
        <input type="number"
               step="0.01"
               name="sale_price"
               class="w-full border rounded-lg px-3 py-2"
               value="{{ old('sale_price', $product->sale_price) }}">
    </div>

    {{-- STOCK --}}
    <div>
        <label class="block text-sm font-semibold mb-1">Stock</label>
        <input type="number"
               name="stock"
               class="w-full border rounded-lg px-3 py-2"
               value="{{ old('stock', $product->stock) }}"
               required>
    </div>

    {{-- CATEGORÍA --}}
    <div>
        <label class="block text-sm font-semibold mb-1">Categoría</label>
        @php $main = old('main_category', $product->main_category); @endphp
        <select id="main_category" name="main_category" class="w-full border rounded-lg px-3 py-2">
            <option value="comida"     {{ $main === 'comida' ? 'selected' : '' }}>Comida</option>
            <option value="juguetes"   {{ $main === 'juguetes' ? 'selected' : '' }}>Juguetes</option>
            <option value="accesorios" {{ $main === 'accesorios' ? 'selected' : '' }}>Accesorios</option>
            <option value="higiene"    {{ $main === 'higiene' ? 'selected' : '' }}>Higiene</option>
        </select>
    </div>

    {{-- ANIMAL --}}
    <div id="animal_box">
        <label class="block text-sm font-semibold mb-1">Animal</label>
        @php $animal = old('animal', $product->animal); @endphp
        <select name="animal" class="w-full border rounded-lg px-3 py-2">
            <option value="">-- Seleccionar --</option>
            <option value="perro" {{ $animal === 'perro' ? 'selected' : '' }}>Perro</option>
            <option value="gato"  {{ $animal === 'gato'  ? 'selected' : '' }}>Gato</option>
            <option value="otros" {{ $animal === 'otros' ? 'selected' : '' }}>Otros</option>
        </select>
    </div>

    {{-- EDAD --}}
    <div id="edad_box">
        <label class="block text-sm font-semibold mb-1">Edad</label>
        @php $edad = old('edad', $product->edad); @endphp
        <select name="edad" class="w-full border rounded-lg px-3 py-2">
            <option value="">-- Seleccionar --</option>
            <option value="cachorro" {{ $edad === 'cachorro' ? 'selected' : '' }}>Cachorro</option>
            <option value="adulto"   {{ $edad === 'adulto'   ? 'selected' : '' }}>Adulto</option>
        </select>
    </div>

    {{-- PESO --}}
    <div id="peso_box">
        <label class="block text-sm font-semibold mb-1">Peso (kg)</label>
        @php $peso = old('peso', $product->peso); @endphp
        <select name="peso" class="w-full border rounded-lg px-3 py-2">
            <option value="">-- Seleccionar --</option>
            <option value="1"  {{ $peso == 1  ? 'selected' : '' }}>1 kg</option>
            <option value="5"  {{ $peso == 5  ? 'selected' : '' }}>5 kg</option>
            <option value="10" {{ $peso == 10 ? 'selected' : '' }}>10 kg</option>
            <option value="15" {{ $peso == 15 ? 'selected' : '' }}>15 kg</option>
        </select>
    </div>

    {{-- TALLA / TAMAÑO --}}
    <div id="size_box">
        <label class="block text-sm font-semibold mb-1">Talla / Tamaño</label>
        @php $size = old('size', $product->size); @endphp
        <select name="size" class="w-full border rounded-lg px-3 py-2">
            <option value="">-- Seleccionar --</option>

            {{-- Tallas para accesorios --}}
            <option value="XS" {{ $size === 'XS' ? 'selected' : '' }}>XS</option>
            <option value="S"  {{ $size === 'S'  ? 'selected' : '' }}>S</option>
            <option value="M"  {{ $size === 'M'  ? 'selected' : '' }}>M</option>
            <option value="L"  {{ $size === 'L'  ? 'selected' : '' }}>L</option>
            <option value="XL" {{ $size === 'XL' ? 'selected' : '' }}>XL</option>

            {{-- Tamaños para juguetes --}}
            <option value="pequeno" {{ $size === 'pequeno' ? 'selected' : '' }}>Pequeño</option>
            <option value="mediano" {{ $size === 'mediano' ? 'selected' : '' }}>Mediano</option>
            <option value="grande"  {{ $size === 'grande'  ? 'selected' : '' }}>Grande</option>
        </select>
    </div>

    {{-- IMAGEN --}}
    <div class="md:col-span-2">
        <label class="block text-sm font-semibold mb-1">Imagen</label>
        <input type="file" name="image" class="w-full border rounded-lg px-3 py-2 mb-3">

        @if ($product->image_url)
            <p class="font-semibold mb-1">Imagen actual:</p>
            <img src="{{ asset($product->image_url) }}" alt="Imagen actual"
                 class="w-40 h-40 object-cover rounded">
        @endif
    </div>

    {{-- JS MOSTRAR/OCULTAR CAMPOS --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mainSelect = document.getElementById('main_category');
            const edadBox    = document.getElementById('edad_box');
            const pesoBox    = document.getElementById('peso_box');
            const sizeBox    = document.getElementById('size_box');

            function update() {
                edadBox.style.display = 'none';
                pesoBox.style.display = 'none';
                sizeBox.style.display = 'none';

                if (mainSelect.value === 'comida') {
                    edadBox.style.display = '';
                    pesoBox.style.display = '';
                }

                if (mainSelect.value === 'juguetes' || mainSelect.value === 'accesorios') {
                    sizeBox.style.display = '';
                }
            }

            mainSelect.addEventListener('change', update);
            update();
        });
    </script>

    {{-- BOTONES --}}
    <div class="md:col-span-2 flex justify-end gap-3 mt-4">
        <button type="submit"
                class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700">
            Actualizar
        </button>

        <a href="{{ route('admin.products.index') }}"
           class="px-6 py-3 bg-gray-300 rounded-xl">
            Cancelar
        </a>
    </div>

</form>

@endsection
