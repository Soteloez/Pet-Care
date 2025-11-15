@extends('layouts.auth')

@section('title', 'Regístrate')

@section('content')
    <div class="flex justify-center -mt-24 mb-4">
        <div class="w-20 h-20 rounded-full bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center shadow-xl">
            <span class="text-white text-3xl">🐾</span>
        </div>
    </div>

    <h2 class="text-center text-xl font-semibold text-gray-700 mb-1">PetCare</h2>
    <p class="text-center text-sm text-gray-500 mb-6">Crea una cuenta para continuar</p>

    @if($errors->any())
        <div class="mb-4 text-sm text-red-700 bg-red-50 p-3 rounded">
            <ul class="list-disc pl-4">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf

        <label class="block text-sm text-gray-700 mb-1">Nombre</label>
        <input name="name" type="text" value="{{ old('name') }}" required
               class="w-full p-3 bg-gray-50 border border-gray-200 rounded-md mb-4 focus:ring-2 focus:ring-purple-200 outline-none"
               placeholder="Tu nombre">

        <label class="block text-sm text-gray-700 mb-1">Email</label>
        <input name="email" type="email" value="{{ old('email') }}" required
               class="w-full p-3 bg-gray-50 border border-gray-200 rounded-md mb-4 focus:ring-2 focus:ring-purple-200 outline-none"
               placeholder="email@ejemplo.com">

        <label class="block text-sm text-gray-700 mb-1">Contraseña</label>
        <input name="password" type="password" required
               class="w-full p-3 bg-gray-50 border border-gray-200 rounded-md mb-4 focus:ring-2 focus:ring-purple-200 outline-none">

        <label class="block text-sm text-gray-700 mb-1">Confirmar contraseña</label>
        <input name="password_confirmation" type="password" required
               class="w-full p-3 bg-gray-50 border border-gray-200 rounded-md mb-6 focus:ring-2 focus:ring-purple-200 outline-none">

        <button type="submit"
                class="w-full py-3 rounded-md text-white font-semibold bg-gradient-to-r from-purple-500 to-pink-500 hover:opacity-95 transition">
            Crear Cuenta
        </button>
    </form>

    <p class="text-center text-sm text-gray-600 mt-4">
        ¿Ya tienes cuenta?
        <a href="{{ route('login') }}" class="text-purple-600 font-semibold hover:underline">Inicia sesión</a>
    </p>
@endsection

