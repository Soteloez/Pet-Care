@extends('admin.layout')

@section('content')

<h1 class="text-4xl font-extrabold mb-10 text-gray-800 tracking-tight">
    Administrador
</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-8">

    <!-- CARD -->
    <div class="p-6 bg-white shadow-lg rounded-2xl border border-gray-200 hover:shadow-xl transition">
        <h2 class="text-gray-600 text-lg font-semibold">Usuarios</h2>
        <p class="text-5xl font-bold text-blue-600 mt-3">{{ $usuariosCount }}</p>
    </div>

    <div class="p-6 bg-white shadow-lg rounded-2xl border border-gray-200 hover:shadow-xl transition">
        <h2 class="text-gray-600 text-lg font-semibold">Productos</h2>
        <p class="text-5xl font-bold text-green-600 mt-3">{{ $productosCount }}</p>
    </div>

    <div class="p-6 bg-white shadow-lg rounded-2xl border border-gray-200 hover:shadow-xl transition">
        <h2 class="text-gray-600 text-lg font-semibold">Mascotas</h2>
        <p class="text-5xl font-bold text-purple-600 mt-3">{{ $petsCount }}</p>
    </div>

</div>

@endsection
