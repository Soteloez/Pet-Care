@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto px-6 py-10">

    <div class="bg-white rounded-3xl shadow p-8">

        {{-- CABECERA --}}
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Perfil de {{ $pet->name }}</h1>

            <form action="{{ route('my-pets.destroy', $pet) }}" method="POST"
                  onsubmit="return confirm('¿Eliminar mascota?')">
                @csrf
                @method('DELETE')
                <button class="text-red-500 text-xl hover:text-red-700">
                    🗑
                </button>
            </form>
        </div>

        {{-- FOTO --}}
        <div class="w-full h-60 bg-gradient-to-b from-pink-50 to-purple-50 rounded-2xl
                    flex items-center justify-center">
            <img src="https://cdn-icons-png.flaticon.com/512/616/616408.png"
                 class="w-28 opacity-40">
        </div>

        {{-- INFORMACIÓN --}}
        <div class="mt-8 bg-white border rounded-2xl p-6">

            <h2 class="text-lg font-semibold mb-4">Información</h2>

            <div class="grid grid-cols-2 gap-4 text-sm">

                <p><strong>Especie:</strong> {{ $pet->species }}</p>
                <p><strong>Raza:</strong> {{ $pet->breed ?? '—' }}</p>

                <p><strong>Nacimiento:</strong>
                    @if ($pet->birth_date)
                        {{ \Carbon\Carbon::parse($pet->birth_date)->format('d/m/Y') }}
                    @else
                        —
                    @endif
                </p>

                <p><strong>Edad:</strong>
                    {{ $pet->birth_date ? \Carbon\Carbon::parse($pet->birth_date)->diffForHumans(null, true) : '—' }}
                </p>

                <p><strong>Color:</strong> {{ $pet->color ?? '—' }}</p>
                <p><strong>Peso:</strong> {{ $pet->weight ?? '—' }} kg</p>

                <div class="col-span-2">
                    <strong>Notas:</strong>
                    <div class="mt-1 p-3 bg-gray-50 rounded-lg text-gray-700 text-sm">
                        {{ $pet->notes ?? 'Sin notas' }}
                    </div>
                </div>

            </div>

        </div>

        {{-- VACUNAS (SI LUEGO AGREGAS) --}}
        <div class="mt-8 bg-white border rounded-2xl p-6">
            <h2 class="text-lg font-semibold mb-4">Vacunas</h2>

            <p class="text-sm text-gray-600">Aún no hay vacunas registradas.</p>
        </div>

        <div class="mt-6">
            <a href="{{ route('my-pets.index') }}"
               class="text-pink-500 text-sm hover:underline">
                ← Volver a Mis Mascotas
            </a>
        </div>

    </div>

</div>

@endsection
