@extends('layouts.app')

@section('content')
<div class="p-6">

    <h1 class="text-2xl font-semibold mb-6">Editar Perfil</h1>

    <div class="bg-white p-6 rounded-xl shadow-sm border max-w-xl mx-auto">

        <!-- Avatar -->
        <div class="flex flex-col items-center mb-6">
            <div class="w-24 h-24 rounded-full bg-gradient-to-r from-fuchsia-500 to-pink-500
                        flex items-center justify-center text-white text-3xl font-bold shadow-md">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>

            <p class="mt-3 text-gray-600 text-sm">{{ $user->email }}</p>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded-md mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST">
            @csrf

            <!-- Nombre -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-600 mb-1">Nombre</label>
                <input type="text" name="name"
                       class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-pink-400 outline-none"
                       value="{{ old('name', $user->name) }}" required>
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-600 mb-1">Correo</label>
                <input type="email" name="email"
                       class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-pink-400 outline-none"
                       value="{{ old('email', $user->email) }}" required>
            </div>

            <!-- Botones -->
            <div class="flex justify-between mt-6">
                <a href="{{ route('profile') }}"
                   class="px-4 py-2 border rounded-lg hover:bg-gray-100 text-gray-600">
                    Cancelar
                </a>

                <button class="px-6 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg shadow">
                    Guardar Cambios
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
