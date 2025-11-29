@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-10">

    <h1 class="text-3xl font-extrabold mb-6 flex items-center gap-3">
        <span class="text-pink-500 text-4xl">🐾</span>
        Registrar Mascota
    </h1>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
            <p class="font-semibold mb-2">Ups, revisa estos campos:</p>
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-3xl shadow-lg p-8">
        <form action="{{ route('my-pets.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nombre --}}
                <div>
                    <label class="block text-sm font-semibold mb-1">
                        🏷️ Nombre <span class="text-pink-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="nombre"
                        value="{{ old('nombre') }}"
                        class="w-full border rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-pink-400 focus:outline-none"
                        placeholder="Firulais, Michi, Pelusa..."
                        required
                    >
                </div>

                {{-- Especie --}}
                <div>
                    <label class="block text-sm font-semibold mb-1">
                        🐾 Especie <span class="text-pink-500">*</span>
                    </label>
                    <select
                        name="especie"
                        class="w-full border rounded-xl px-3 py-2.5 text-sm bg-white focus:ring-2 focus:ring-pink-400 focus:outline-none"
                        required
                    >
                        <option value="" disabled {{ old('especie') ? '' : 'selected' }}>Selecciona una especie</option>
                        <option value="Perro"  {{ old('especie') === 'Perro' ? 'selected' : '' }}>🐶 Perro</option>
                        <option value="Gato"   {{ old('especie') === 'Gato' ? 'selected' : '' }}>🐱 Gato</option>
                        <option value="Conejo" {{ old('especie') === 'Conejo' ? 'selected' : '' }}>🐰 Conejo</option>
                        <option value="Ave"    {{ old('especie') === 'Ave' ? 'selected' : '' }}>🕊️ Ave</option>
                        <option value="Hámster"{{ old('especie') === 'Hámster' ? 'selected' : '' }}>🐹 Hámster</option>
                        <option value="Tortuga"{{ old('especie') === 'Tortuga' ? 'selected' : '' }}>🐢 Tortuga</option>
                        <option value="Otra"   {{ old('especie') === 'Otra' ? 'selected' : '' }}>✨ Otra</option>
                    </select>
                </div>

                {{-- Género --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold mb-1">
                        
                    </label>

<div>
    <label class="block text-sm font-semibold mb-1">
        ⚧ Género
    </label>
    <select
        name="genero"
        class="w-full border rounded-xl px-3 py-2.5 text-sm bg-white focus:ring-2 focus:ring-pink-400 focus:outline-none"
    >
        <option value="" {{ old('genero') ? '' : 'selected' }}>Selecciona género (opcional)</option>
        <option value="macho"  {{ old('genero') === 'macho' ? 'selected' : '' }}>🐶 Macho</option>
        <option value="hembra" {{ old('genero') === 'hembra' ? 'selected' : '' }}>🐱 Hembra</option>
    </select>
</div>

                    <p class="text-xs text-gray-400 mt-1">
                        Opcional, pero ayuda a tener mejor perfil de tu mascota.
                    </p>
                </div>

                {{-- Raza --}}
                <div>
                    <label class="block text-sm font-semibold mb-1">
                        🧬 Raza
                    </label>
                    <input
                        type="text"
                        name="raza"
                        value="{{ old('raza') }}"
                        class="w-full border rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-pink-400 focus:outline-none"
                        placeholder="Labrador, Siamesa, Mestizo..."
                    >
                </div>

                {{-- Fecha de nacimiento --}}
                <div>
                    <label class="block text-sm font-semibold mb-1">
                        🎂 Fecha de nacimiento <span class="text-pink-500">*</span>
                    </label>
                    <input
                        type="date"
                        name="fecha_nacimiento"
                        value="{{ old('fecha_nacimiento') }}"
                        class="w-full border rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-pink-400 focus:outline-none"
                        required
                    >
                </div>

                {{-- Peso --}}
                <div>
                    <label class="block text-sm font-semibold mb-1">
                        ⚖️ Peso (kg)
                    </label>
                    <input
                        type="number"
                        step="0.01"
                        name="peso"
                        value="{{ old('peso') }}"
                        class="w-full border rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-pink-400 focus:outline-none"
                        placeholder="Ej: 5.30"
                    >
                </div>

                {{-- Color --}}
                <div>
                    <label class="block text-sm font-semibold mb-1">
                        🎨 Color
                    </label>
                    <input
                        type="text"
                        name="color"
                        value="{{ old('color') }}"
                        class="w-full border rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-pink-400 focus:outline-none"
                        placeholder="Blanco, marrón, atigrado..."
                    >
                </div>
            </div>

            {{-- Notas --}}
            <div>
                <label class="block text-sm font-semibold mb-1">
                    📝 Notas / Descripción
                </label>
                <textarea
                    name="notas"
                    rows="3"
                    class="w-full border rounded-2xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-pink-400 focus:outline-none"
                    placeholder="Ej: Es juguetón, le teme a los truenos, no se lleva bien con gatos..."
                >{{ old('notas') }}</textarea>
            </div>

            {{-- Imagen --}}
            <div>
                <label class="block text-sm font-semibold mb-1">
                    📸 Foto de la mascota
                </label>
                <input
                    type="file"
                    name="image"
                    accept="image/*"
                    class="w-full text-sm"
                >
                <p class="text-xs text-gray-400 mt-1">
                    Opcional. Máx. 2 MB (JPG, PNG, etc.).
                </p>
            </div>

            {{-- Botones --}}
            <div class="flex items-center justify-between pt-4">
                <a href="{{ route('my-pets.index') }}"
                   class="px-4 py-2 rounded-full border border-gray-300 text-sm text-gray-700 hover:bg-gray-50">
                    Cancelar
                </a>

                <button type="submit"
                        class="px-6 py-2.5 rounded-full bg-gradient-to-r from-pink-500 to-fuchsia-500
                               text-white text-sm font-semibold shadow-md hover:from-pink-600 hover:to-fuchsia-600">
                    Registrar Mascota ✨
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
