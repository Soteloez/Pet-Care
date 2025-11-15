@extends('layouts.auth')

@section('title', 'Iniciar Sesión')

@section('content')
    {{-- Avatar --}}
    <div class="flex justify-center -mt-24 mb-4">
        <div class="w-20 h-20 rounded-full bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center shadow-xl">
            {{-- puedes cambiar el emoji por una imagen si tienes --}}
            <span class="text-white text-3xl">🐾</span>
        </div>
    </div>

    <h2 class="text-center text-xl font-semibold text-gray-700 mb-1">PetCare</h2>
    <p class="text-center text-sm text-gray-500 mb-6">Inicia sesión para continuar</p>

    {{-- Mensaje de sesión --}}
    @if(session('success'))
        <div class="mb-4 text-sm text-green-700 bg-green-100 p-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- Errores globales --}}
    @if($errors->any())
        <div class="mb-4 text-sm text-red-700 bg-red-50 p-3 rounded">
            <ul class="list-disc pl-4">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">

        @csrf

        <label class="block text-sm text-gray-700 mb-1">Email</label>
        <input name="email" type="email" value="{{ old('email') }}" required
               class="w-full p-3 bg-gray-50 border border-gray-200 rounded-md mb-4 focus:ring-2 focus:ring-purple-200 outline-none"
               placeholder="tu@email.com">

        <label class="block text-sm text-gray-700 mb-1">Contraseña</label>
        <input name="password" type="password" required
               class="w-full p-3 bg-gray-50 border border-gray-200 rounded-md mb-5 focus:ring-2 focus:ring-purple-200 outline-none"
               placeholder="••••••••">

        <button type="submit"
                class="w-full py-3 rounded-md text-white font-semibold bg-gradient-to-r from-purple-500 to-pink-500 hover:opacity-95 transition">
            Iniciar Sesión
        </button>
    </form>

    {{-- separador --}}
    <div class="flex items-center gap-3 my-6">
        <div class="flex-1 border-t border-gray-200"></div>
        <div class="text-xs text-gray-400">o</div>
        <div class="flex-1 border-t border-gray-200"></div>
    </div>

    <a href="{{ route('home') }}" class="block w-full text-center py-3 rounded-md border border-purple-300 text-purple-600 font-medium hover:bg-purple-50 transition mb-4">
        Continuar como Visitante
    </a>

    <p class="text-center text-sm text-gray-600">
        ¿No tienes cuenta?
        <a href="{{ route('register') }}" class="text-purple-600 font-semibold hover:underline">Regístrate</a>
    </p>
@endsection

