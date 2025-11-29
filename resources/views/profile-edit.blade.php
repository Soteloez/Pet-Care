@extends('layouts.app')

@section('title', 'Editar Perfil')

@section('content')
@php
    $parts = preg_split('/\s+/', trim($user->name));
    $first = $parts[0] ?? '';
    $last  = $parts[count($parts) - 1] ?? '';
    $initials = strtoupper(substr($first, 0, 1) . substr($last, 0, 1));
@endphp

<div class="max-w-3xl mx-auto space-y-6">

    <div class="bg-gradient-to-r from-pink-500 via-fuchsia-500 to-purple-500 rounded-3xl shadow-sm text-white px-8 py-8 flex flex-col items-center text-center">
        <div class="w-16 h-16 rounded-full bg-white/10 flex items-center justify-center mb-3 shadow-lg">
            <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center text-xl font-semibold">
                {{ $initials }}
            </div>
        </div>
        <p class="text-sm text-white/80 mb-1">Editando tu cuenta</p>
        <h1 class="text-xl font-semibold mb-1">{{ $user->name }}</h1>
        <p class="text-xs text-white/80">{{ $user->email }}</p>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
        <form action="{{ route('profile.update') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">
                    Nombre completo
                </label>
                <input type="text"
                       name="name"
                       value="{{ old('name', $user->name) }}"
                       class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm
                              focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-pink-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">
                    Correo electrónico
                </label>
                <input type="email"
                       name="email"
                       value="{{ old('email', $user->email) }}"
                       class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm
                              focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-pink-500">
            </div>

            <div class="flex items-center justify-between pt-4 border-t border-slate-100 mt-2">
                <a href="{{ route('profile') }}"
                   class="text-sm text-slate-500 hover:text-slate-700">
                    Cancelar
                </a>

                <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2 rounded-full bg-pink-600
                               text-white text-sm font-semibold shadow-md hover:bg-pink-700">
                    Guardar cambios
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
