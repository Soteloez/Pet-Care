<div class="space-y-6">

    {{-- Nombre --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-sm font-semibold mb-1">Nombre</label>
            <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}"
                   class="w-full border rounded-lg px-3 py-2">
        </div>

        {{-- Precio --}}
        <div>
            <label class="block text-sm font-semibold mb-1">Precio</label>
            <input type="number" step="0.01" name="price"
                   value="{{ old('price', $product->price ?? '') }}"
                   class="w-full border rounded-lg px-3 py-2">
        </div>

        {{-- Precio Oferta --}}
        <div>
            <label class="block text-sm font-semibold mb-1">Precio oferta</label>
            <input type="number" step="0.01" name="sale_price"
                   value="{{ old('sale_price', $product->sale_price ?? '') }}"
                   class="w-full border rounded-lg px-3 py-2">
        </div>

        {{-- Stock --}}
        <div>
            <label class="block text-sm font-semibold mb-1">Stock</label>
            <input type="number" name="stock"
                   value="{{ old('stock', $product->stock ?? 0) }}"
                   class="w-full border rounded-lg px-3 py-2">
        </div>

        {{-- Descripción --}}
        <div class="md:col-span-2">
            <label class="block text-sm font-semibold mb-1">Descripción</label>
            <textarea name="description" rows="3"
                      class="w-full border rounded-lg px-3 py-2">{{ old('description', $product->description ?? '') }}</textarea>
        </div>

        <!-- ========================================================= -->
        <!--   CAMPOS DINÁMICOS PARA FILTROS DEL CATÁLOGO              -->
        <!-- ========================================================= -->

        {{-- Categoría Principal --}}
        <div>
            <label class="block text-sm font-semibold mb-1">Categoría Principal</label>
            <select id="main_category" name="main_category"
                class="w-full border rounded-lg px-3 py-2">
                <option value="">-- Seleccionar --</option>
                <option value="comida" {{ old('main_category', $product->main_category ?? '') == 'comida' ? 'selected' : '' }}>Comida</option>
                <option value="juguetes" {{ old('main_category', $product->main_category ?? '') == 'juguetes' ? 'selected' : '' }}>Juguetes</option>
                <option value="accesorios" {{ old('main_category', $product->main_category ?? '') == 'accesorios' ? 'selected' : '' }}>Accesorios</option>
                <option value="higiene" {{ old('main_category', $product->main_category ?? '') == 'higiene' ? 'selected' : '' }}>Higiene</option>
            </select>
        </div>

        {{-- Animal --}}
        <div id="animal_box">
            <label class="block text-sm font-semibold mb-1">Animal</label>
            <select id="animal" name="animal"
                class="w-full border rounded-lg px-3 py-2">
                <option value="">-- Seleccionar --</option>
                <option value="perro" {{ old('animal', $product->animal ?? '') == 'perro' ? 'selected' : '' }}>Perro</option>
                <option value="gato" {{ old('animal', $product->animal ?? '') == 'gato' ? 'selected' : '' }}>Gato</option>
                <option value="otros" {{ old('animal', $product->animal ?? '') == 'otros' ? 'selected' : '' }}>Otros</option>
            </select>
        </div>

        {{-- Edad (solo Comida) --}}
        <div id="edad_box" class="hidden">
            <label class="block text-sm font-semibold mb-1">Edad</label>
            <select id="edad" name="edad"
                class="w-full border rounded-lg px-3 py-2">
                <option value="">-- Seleccionar --</option>
                <option value="cachorro" {{ old('edad', $product->edad ?? '') == 'cachorro' ? 'selected' : '' }}>Cachorro</option>
                <option value="adulto" {{ old('edad', $product->edad ?? '') == 'adulto' ? 'selected' : '' }}>Adulto</option>
            </select>
        </div>

        {{-- Peso (solo comida) --}}
        <div id="peso_box" class="hidden">
            <label class="block text-sm font-semibold mb-1">Peso (kg)</label>
            <select id="peso" name="peso"
                class="w-full border rounded-lg px-3 py-2">
                <option value="">-- Seleccionar --</option>
                <option value="1" {{ old('peso', $product->peso ?? '') == '1' ? 'selected' : '' }}>1 kg</option>
                <option value="5" {{ old('peso', $product->peso ?? '') == '5' ? 'selected' : '' }}>5 kg</option>
                <option value="10" {{ old('peso', $product->peso ?? '') == '10' ? 'selected' : '' }}>10 kg</option>
                <option value="15" {{ old('peso', $product->peso ?? '') == '15' ? 'selected' : '' }}>15 kg</option>
            </select>
        </div>

        {{-- Tamaño del Juguete --}}
        <div id="toy_size_box" class="hidden">
            <label class="block text-sm font-semibold mb-1">Tamaño del Juguete</label>
            <select id="toy_size" name="toy_size"
                class="w-full border rounded-lg px-3 py-2">
                <option value="">-- Seleccionar --</option>
                <option value="pequeno" {{ old('toy_size', $product->toy_size ?? '') == 'pequeno' ? 'selected' : '' }}>Pequeño</option>
                <option value="mediano" {{ old('toy_size', $product->toy_size ?? '') == 'mediano' ? 'selected' : '' }}>Mediano</option>
                <option value="grande" {{ old('toy_size', $product->toy_size ?? '') == 'grande' ? 'selected' : '' }}>Grande</option>
            </select>
        </div>

        {{-- Talla (Accesorios) --}}
        <div id="talla_box" class="hidden">
            <label class="block text-sm font-semibold mb-1">Talla</label>
            <select id="talla" name="talla"
                class="w-full border rounded-lg px-3 py-2">
                <option value="">-- Seleccionar --</option>
                <option value="XS" {{ old('talla', $product->talla ?? '') == 'XS' ? 'selected' : '' }}>XS</option>
                <option value="S" {{ old('talla', $product->talla ?? '') == 'S' ? 'selected' : '' }}>S</option>
                <option value="M" {{ old('talla', $product->talla ?? '') == 'M' ? 'selected' : '' }}>M</option>
                <option value="L" {{ old('talla', $product->talla ?? '') == 'L' ? 'selected' : '' }}>L</option>
                <option value="XL" {{ old('talla', $product->talla ?? '') == 'XL' ? 'selected' : '' }}>XL</option>
            </select>
        </div>

        {{-- Imagen --}}
        <div>
            <label class="block text-sm font-semibold mb-1">Imagen</label>
            <input type="file" name="image" class="w-full border rounded-lg px-3 py-2">
            
            @if(isset($product) && $product->image_url)
                <img src="{{ asset($product->image_url) }}"
                     class="w-20 h-20 object-cover rounded-lg mt-2">
            @endif
        </div>

    </div>

    {{-- BOTONES --}}
    <div class="flex justify-end gap-4 pt-4">
        <a href="{{ route('admin.products.index') }}"
           class="px-5 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100">
            Cancelar
        </a>

        <button class="px-6 py-2 rounded-lg bg-blue-600 text-white font-bold hover:bg-blue-700 shadow">
            Guardar
        </button>
    </div>
</div>

{{-- SCRIPT PARA MOSTRAR / OCULTAR CAMPOS --}}
<script>
function actualizarCampos() {
    let cat = document.getElementById('main_category').value;

    const edad = document.getElementById('edad_box');
    const peso = document.getElementById('peso_box');
    const toy = document.getElementById('toy_size_box');
    const talla = document.getElementById('talla_box');

    edad.classList.add('hidden');
    peso.classList.add('hidden');
    toy.classList.add('hidden');
    talla.classList.add('hidden');

    if(cat === "comida"){
        edad.classList.remove('hidden');
        peso.classList.remove('hidden');
    }

    if(cat === "juguetes"){
        toy.classList.remove('hidden');
    }

    if(cat === "accesorios"){
        talla.classList.remove('hidden');
    }
}

// Ejecutar cuando el usuario cambia la categoría
document.getElementById('main_category').addEventListener('change', actualizarCampos);

// Ejecutar al cargar la página (para EDITAR)
document.addEventListener('DOMContentLoaded', actualizarCampos);
</script>
