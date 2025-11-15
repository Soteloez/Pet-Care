@extends('layouts.app')

@section('content')
<div class="p-6">

    <!-- Título -->
    <h1 class="text-2xl font-semibold mb-6">Mi Perfil</h1>

    <!-- HEADER DEL PERFIL -->
    <div class="bg-gradient-to-b from-pink-50 to-pink-100 rounded-xl p-8 flex flex-col items-center shadow-sm">

        <!-- Avatar -->
        <div class="w-24 h-24 rounded-full bg-gradient-to-r from-fuchsia-500 to-pink-500
                    flex items-center justify-center text-white text-3xl font-bold shadow-md">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>

        <!-- Nombre -->
        <h2 class="text-xl font-semibold mt-4">{{ $user->name }}</h2>

        <!-- Email -->
        <p class="text-gray-600 text-sm">{{ $user->email }}</p>

        <!-- Botón Editar -->
        <a href="{{ route('profile.edit') }}"
           class="mt-4 px-4 py-2 text-sm border border-gray-300 rounded-lg hover:bg-gray-100 transition flex items-center gap-2">
            ✏️ Editar Perfil
        </a>
    </div>

    <!-- INFORMACIÓN PERSONAL -->
    <div class="bg-white mt-8 rounded-xl p-6 shadow-sm border">

        <h2 class="text-lg font-semibold mb-4">Información Personal</h2>

        <!-- Nombre -->
        <div class="flex items-start gap-3 bg-gray-50 p-4 rounded-lg mb-3">
            <div class="text-purple-600 text-xl">👤</div>
            <div>
                <p class="text-sm font-semibold text-gray-700">Nombre</p>
                <p class="text-gray-600">{{ $user->name }}</p>
            </div>
        </div>

        <!-- Email -->
        <div class="flex items-start gap-3 bg-gray-50 p-4 rounded-lg">
            <div class="text-purple-600 text-xl">✉️</div>
            <div>
                <p class="text-sm font-semibold text-gray-700">Email</p>
                <p class="text-gray-600">{{ $user->email }}</p>
            </div>
        </div>

    </div>

    <!-- MI ACTIVIDAD -->
    <div class="bg-white mt-8 rounded-xl p-6 shadow-sm border">

        <h2 class="text-lg font-semibold mb-4">Mi Actividad</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <!-- Mascotas -->
            <div class="p-4 rounded-lg bg-purple-100 flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-purple-600 flex items-center justify-center text-white text-xl">🐾</div>
                <div>
                    <p class="text-xl font-bold">{{ $petsCount ?? 0 }}</p>
                    <p class="text-gray-600 text-sm">Mascotas</p>
                </div>
            </div>

            <!-- Favoritos -->
            <div class="p-4 rounded-lg bg-pink-100 flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-pink-500 flex items-center justify-center text-white text-xl">❤️</div>
                <div>
                    <p class="text-xl font-bold">{{ $favoritesCount ?? 0 }}</p>
                    <p class="text-gray-600 text-sm">Favoritos</p>
                </div>
            </div>

            <!-- Pedidos -->
            <div class="p-4 rounded-lg bg-blue-100 flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-blue-500 flex items-center justify-center text-white text-xl">📦</div>
                <div>
                    <p class="text-xl font-bold">{{ $ordersCount ?? 0 }}</p>
                    <p class="text-gray-600 text-sm">Pedidos</p>
                </div>
            </div>

            <!-- Vacunas -->
            <div class="p-4 rounded-lg bg-orange-100 flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-orange-500 flex items-center justify-center text-white text-xl">💉</div>
                <div>
                    <p class="text-xl font-bold">{{ $vaccinesCount ?? 0 }}</p>
                    <p class="text-gray-600 text-sm">Vacunas Pendientes</p>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection
