<div class="space-y-4">

    <div>
        <label class="block font-semibold mb-1">Nombre</label>
        <input type="text" name="name" value="{{ old('name', $pet->name ?? '') }}"
               class="w-full border rounded-lg px-3 py-2">
    </div>

    <div>
        <label class="block font-semibold mb-1">Especie</label>
        <input type="text" name="species" value="{{ old('species', $pet->species ?? '') }}"
               class="w-full border rounded-lg px-3 py-2">
    </div>

    <div>
        <label class="block font-semibold mb-1">Raza</label>
        <input type="text" name="breed" value="{{ old('breed', $pet->breed ?? '') }}"
               class="w-full border rounded-lg px-3 py-2">
    </div>

    <div>
        <label class="block font-semibold mb-1">Fecha de nacimiento</label>
        <input type="date" name="birth_date" value="{{ old('birth_date', $pet->birth_date ?? '') }}"
               class="w-full border rounded-lg px-3 py-2">
    </div>

    <div>
        <label class="block font-semibold mb-1">Imagen</label>
        <input type="file" name="image" class="w-full border rounded-lg px-3 py-2 bg-white">

        @if(isset($pet) && $pet->image_url)
            <img src="{{ asset($pet->image_url) }}" class="w-20 h-20 object-cover rounded-lg mt-2">
        @endif
    </div>

    <div class="flex justify-end gap-4 pt-4">
        <a href="{{ route('my-pets.index') }}"
           class="px-5 py-2 border rounded-lg hover:bg-gray-100">
            Cancelar
        </a>

        <button class="px-6 py-2 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700">
            Guardar
        </button>
    </div>

</div>
