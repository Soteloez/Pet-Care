@extends('layouts.app')

@section('title', 'Mi Perfil')

@section('content')

@php
    // Iniciales tipo "DS"
    $parts = preg_split('/\s+/', trim($user->name));
    $first = mb_substr($parts[0] ?? '', 0, 1);
    $last  = mb_substr($parts[count($parts) - 1] ?? '', 0, 1);
    $initials = mb_strtoupper($first . $last);
@endphp

{{-- Mensaje de éxito al actualizar --}}
@if(session('success'))
    <div class="mb-4 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
        ✅ {{ session('success') }}
    </div>
@endif

<h1 class="text-2xl font-bold mb-4 text-slate-900">Mi Perfil</h1>

{{-- CABECERA CON GRADIENTE --}}
<section class="mb-8">
    <div class="w-full rounded-3xl bg-gradient-to-r from-pink-500 via-fuchsia-500 to-purple-500 p-8 text-center text-white shadow-lg">
        <div class="flex flex-col items-center gap-3">
            <div class="w-20 h-20 rounded-full bg-white/20 flex items-center justify-center shadow-md">
                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-pink-500 via-purple-500 to-fuchsia-500
                            flex items-center justify-center text-xl font-semibold">
                    {{ $initials }}
                </div>
            </div>

            <div>
                <p class="text-lg font-semibold">{{ $user->name }}</p>
                <p class="text-sm text-white/80">{{ $user->email }}</p>
            </div>

            <a href="{{ route('profile.edit') }}"
               class="inline-flex items-center gap-2 mt-2 px-4 py-2 rounded-full bg-white text-pink-600 text-sm font-medium shadow hover:bg-slate-50">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                          d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.5 16.15 6.75 17.25l1.1-3.75 9.012-8.987z" />
                </svg>
                Editar perfil
            </a>
        </div>
    </div>
</section>

{{-- INFORMACIÓN PERSONAL --}}
<section class="mb-6">
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="text-sm font-semibold text-slate-900">Información Personal</h2>
        </div>

        <div class="px-6 py-4 space-y-4">

            {{-- Nombre --}}
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-full bg-violet-100 flex items-center justify-center text-violet-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M5.121 17.804A9 9 0 0112 15a9 9 0 016.879 2.804M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-xs uppercase tracking-wide text-slate-400">Nombre</p>
                    <p class="text-sm font-medium text-slate-900">{{ $user->name }}</p>
                </div>
            </div>

            {{-- Email --}}
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-full bg-sky-100 flex items-center justify-center text-sky-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M4 6.75A2.75 2.75 0 016.75 4h10.5A2.75 2.75 0 0120 6.75v10.5A2.75 2.75 0 0117.25 20H6.75A2.75 2.75 0 014 17.25V6.75z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M4.5 7.5 12 12.75 19.5 7.5" />
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-xs uppercase tracking-wide text-slate-400">Correo electrónico</p>
                    <p class="text-sm font-medium text-slate-900">{{ $user->email }}</p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- MI ACTIVIDAD --}}
<section class="mb-6">
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="text-sm font-semibold text-slate-900">Mi Actividad</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 px-6 py-6">

            {{-- Mascotas --}}
            <div class="flex items-center gap-4 px-4 py-4 rounded-2xl bg-violet-50">
                <div class="w-11 h-11 rounded-full bg-violet-600 flex items-center justify-center text-white">
                    🐾
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wide text-slate-500">Mascotas</p>
                    <p class="text-2xl font-bold text-slate-900">{{ $petsCount }}</p>
                </div>
            </div>

            {{-- Favoritos --}}
            <div class="flex items-center gap-4 px-4 py-4 rounded-2xl bg-pink-50">
                <div class="w-11 h-11 rounded-full bg-gradient-to-br from-pink-500 to-fuchsia-500 flex items-center justify-center text-white">
                    ❤️
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wide text-slate-500">Favoritos</p>
                    <p class="text-2xl font-bold text-slate-900">{{ $favoritesCount }}</p>
                </div>
            </div>

            {{-- Pedidos --}}
            <div class="flex items-center gap-4 px-4 py-4 rounded-2xl bg-sky-50">
                <div class="w-11 h-11 rounded-full bg-sky-500 flex items-center justify-center text-white">
                    📦
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wide text-slate-500">Pedidos</p>
                    <p class="text-2xl font-bold text-slate-900">{{ $ordersCount }}</p>
                </div>
            </div>

            {{-- Vacunas pendientes --}}
            <div class="flex items-center gap-4 px-4 py-4 rounded-2xl bg-amber-50">
                <div class="w-11 h-11 rounded-full bg-amber-500 flex items-center justify-center text-white">
                    💉
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wide text-slate-500">Vacunas pendientes</p>
                    <p class="text-2xl font-bold text-slate-900">{{ $pendingVaccinesCount }}</p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- RESUMEN --}}
<section class="mb-10">
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="text-sm font-semibold text-slate-900">Resumen</h2>
        </div>

        <div class="px-6 py-5 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">

            <div class="flex items-center justify-between px-4 py-3 rounded-2xl bg-slate-50">
                <span class="text-slate-500">Total gastado</span>
                <span class="font-semibold text-slate-900">
                    ${{ number_format($totalSpent, 2) }}
                </span>
            </div>

            <div class="flex items-center justify-between px-4 py-3 rounded-2xl bg-slate-50">
                <span class="text-slate-500">Pedidos completados</span>
                <span class="font-semibold text-slate-900">
                    {{ $completedOrdersCount }}
                </span>
            </div>

        </div>
    </div>
</section>

@endsection
