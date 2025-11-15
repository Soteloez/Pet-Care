@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-6">Mis Mascotas</h1>

<a href="{{ route('my-pets.create') }}"
   class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
    + Registrar mascota
</a>

@if (session('success'))
    <div class="mt-4 p-3 bg-green-100 text-green-700 rounded-lg">
        {{ session('success') }}
    </div>
@endif

<div class="mt-6 bg-white shadow rounded-xl p-4">
    <table class="w-full">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 text-left">Nombre</th>
                <th class="p-3 text-left">Especie</th>
                <th class="p-3 text-left">Raza</th>                {{-- NUEVO --}}
                <th class="p-3 text-left">Fecha de nacimiento</th>  {{-- NUEVO --}}
                <th class="p-3 text-left">Imagen</th>
                <th class="p-3 text-right">Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($pets as $pet)
                <tr class="border-t">
                    <td class="p-3">{{ $pet->name }}</td>
                    <td class="p-3">{{ $pet->species }}</td>

                    {{-- RAZA --}}
                    <td class="p-3">
                        {{ $pet->breed ?? '—' }}
                    </td>

                    {{-- FECHA DE NACIMIENTO --}}
                    <td class="p-3">
                        {{ $pet->birth_date ? \Carbon\Carbon::parse($pet->birth_date)->format('d/m/Y') : '—' }}
                    </td>

                    {{-- IMAGEN --}}
                    <td class="p-3">
                        @if ($pet->image_url)
                            {{-- si la guardas en storage/public usa asset("storage/...") --}}
                            <img src="{{ asset('storage/' . $pet->image_url) }}" class="w-14 h-14 rounded-lg object-cover">
                        @else
                            <span class="text-gray-500 text-sm">Sin foto</span>
                        @endif
                    </td>

                    <td class="p-3 text-right">
                        <a href="{{ route('my-pets.edit', $pet) }}"
                           class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-lg hover:bg-yellow-200">
                            Editar
                        </a>

                        <form action="{{ route('my-pets.destroy', $pet) }}" method="POST"
                              class="inline-block"
                              onsubmit="return confirm('¿Eliminar?')">
                            @csrf
                            @method('DELETE')
                            <button class="px-3 py-1 bg-red-100 text-red-600 rounded-lg hover:bg-red-200">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>

    </table>
</div>

{{ $pets->links() }}

@endsection
