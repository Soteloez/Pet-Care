@extends('admin.layout')

@section('content')

<h1 class="text-3xl font-bold mb-8">Administrador</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <div class="bg-white p-6 shadow rounded-xl">
        <h2 class="font-semibold mb-1">Usuarios</h2>
        <p class="text-4xl font-bold text-blue-600">{{ $usersCount }}</p>
    </div>

    <div class="bg-white p-6 shadow rounded-xl">
        <h2 class="font-semibold mb-1">Productos</h2>
        <p class="text-4xl font-bold text-green-600">{{ $productsCount }}</p>
    </div>

    <div class="bg-white p-6 shadow rounded-xl">
        <h2 class="font-semibold mb-1">Mascotas</h2>
        <p class="text-4xl font-bold text-purple-600">{{ $petsCount }}</p>
    </div>

</div>

@endsection
