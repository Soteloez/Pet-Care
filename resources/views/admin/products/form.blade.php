<div class="space-y-6">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-sm font-semibold mb-1">Nombre</label>
            <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}"
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Precio</label>
            <input type="number" step="0.01" name="price"
                   value="{{ old('price', $product->price ?? '') }}"
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Precio oferta</label>
            <input type="number" step="0.01" name="sale_price"
                   value="{{ old('sale_price', $product->sale_price ?? '') }}"
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Stock</label>
            <input type="number" name="stock"
                   value="{{ old('stock', $product->stock ?? 0) }}"
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-semibold mb-1">Descripción</label>
            <textarea name="description" rows="3"
                      class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">{{ old('description', $product->description ?? '') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Categoría (ID)</label>
            <input type="number" name="category_id"
                   value="{{ old('category_id', $product->category_id ?? '') }}"
                   class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Imagen</label>
            <input type="file" name="image"
                   class="w-full border rounded-lg px-3 py-2 bg-white">

            @if(isset($product) && $product->image_url)
                <img src="{{ asset($product->image_url) }}" class="w-20 h-20 object-cover rounded-lg mt-2">
            @endif
        </div>
    </div>

    <!-- BOTONES -->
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
