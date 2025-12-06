<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>PetCare - @yield('title', 'Tu tienda de mascotas')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-slate-800">

<header class="bg-white shadow-sm border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-6 lg:px-10">
        <div class="flex items-center justify-between h-16 gap-8">

            {{-- LOGO IZQUIERDA --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-pink-500 via-fuchsia-500 to-purple-500
                            flex items-center justify-center shadow-sm">
                    <span class="text-white text-xl">🐾</span>
                </div>
                <div class="leading-tight">
                    <p class="text-sm font-semibold text-slate-900">PetCare</p>
                    <p class="text-[11px] text-slate-400">Tu tienda de mascotas</p>
                </div>
            </a>

            @php
                $linkBase  = 'inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-sm font-medium transition';
                $iconClass = 'w-4 h-4';
                $cart      = session('cart', []);
                $cartCount = collect($cart)->sum('quantity');
            @endphp

            {{-- MENÚ CENTRAL --}}
            <nav class="flex-1 flex items-center justify-center gap-10 text-slate-600">

                {{-- INICIO --}}
                <a href="{{ route('home') }}"
                   class="{{ $linkBase }} {{ request()->routeIs('home') ? 'bg-pink-500 text-white shadow-sm' : 'hover:text-slate-900' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="{{ $iconClass }}"
                         fill="none" viewBox="0 0 24 24" stroke-width="1.7"
                         stroke="{{ request()->routeIs('home') ? 'white' : '#4b5563' }}">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M3 10.5 12 4l9 6.5M5 10.5V20h4.5v-4.5h5V20H19v-9.5" />
                    </svg>
                    <span>Inicio</span>
                </a>

                {{-- CATÁLOGO --}}
                <a href="{{ route('catalog') }}"
                   class="{{ $linkBase }} {{ request()->routeIs('catalog') ? 'bg-pink-500 text-white shadow-sm' : 'hover:text-slate-900' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="{{ $iconClass }}"
                         fill="none" viewBox="0 0 24 24" stroke-width="1.7"
                         stroke="{{ request()->routeIs('catalog') ? 'white' : '#4b5563' }}">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M4 4h7v7H4V4zm9 0h7v7h-7V4zM4 13h7v7H4v-7zm9 0h7v7h-7v-7z" />
                    </svg>
                    <span>Catálogo</span>
                </a>

                {{-- FAVORITOS --}}
                <a href="{{ route('favorites.index') }}"
                   class="{{ $linkBase }} {{ request()->routeIs('favorites.*') ? 'bg-pink-500 text-white shadow-sm' : 'hover:text-slate-900' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="{{ $iconClass }}"
                         fill="none" viewBox="0 0 24 24" stroke-width="1.7"
                         stroke="{{ request()->routeIs('favorites.*') ? 'white' : '#4b5563' }}">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 21s-5.5-3.6-8-6.7C2 12.4 2 9.5 4 7.6c1.6-1.5 4.1-1.3 5.6.2L12 10l2.4-2.2c1.5-1.5 4-1.7 5.6-.2 2 1.9 2 4.8 0 6.7-2.5 3.1-8 6.7-8 6.7z" />
                    </svg>
                    <span>Favoritos</span>
                </a>

                {{-- PEDIDOS --}}
                <a href="{{ route('orders.index') }}"
                   class="{{ $linkBase }} {{ request()->routeIs('orders.*') ? 'bg-pink-500 text-white shadow-sm' : 'hover:text-slate-900' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="{{ $iconClass }}"
                         fill="none" viewBox="0 0 24 24" stroke-width="1.7"
                         stroke="{{ request()->routeIs('orders.*') ? 'white' : '#4b5563' }}">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 12 4 7.5M12 12l8-4.5M12 12v9" />
                    </svg>
                    <span>Pedidos</span>
                </a>

                {{-- MASCOTAS --}}
                <a href="{{ route('my-pets.index') }}"
                   class="{{ $linkBase }} {{ request()->routeIs('my-pets.*') ? 'bg-pink-500 text-white shadow-sm' : 'hover:text-slate-900' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="{{ $iconClass }}"
                         fill="none" viewBox="0 0 24 24" stroke-width="1.7"
                         stroke="{{ request()->routeIs('my-pets.*') ? 'white' : '#4b5563' }}">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M5.5 9A1.9 1.9 0 1 0 5.5 5.2 1.9 1.9 0 0 0 5.5 9zm4.8-2.4A1.9 1.9 0 1 0 10.3 2.8a1.9 1.9 0 0 0 0 3.8zm3.4 0a1.9 1.9 0 1 0 0-3.8 1.9 1.9 0 0 0 0 3.8zm4.8 2.4a1.9 1.9 0 1 0 0-3.8 1.9 1.9 0 0 0 0 3.8zM7.2 13.5c-1.3 1.1-1.6 3-1 4.4.8 1.7 2.7 2.6 5.8 2.6s5-0.9 5.8-2.6c0.6-1.4 0.3-3.3-1-4.4-1.6-1.3-3.2-1.6-4.8-1.6s-3.2.3-4.8 1.6z" />
                    </svg>
                    <span>Mascotas</span>
                </a>

                {{-- CARRITO --}}
                <a href="{{ route('cart.index') }}"
                   class="{{ $linkBase }} {{ request()->routeIs('cart.*') ? 'bg-pink-500 text-white shadow-sm' : 'hover:text-slate-900' }} relative">
                    <svg xmlns="http://www.w3.org/2000/svg" class="{{ $iconClass }}"
                         fill="none" viewBox="0 0 24 24" stroke-width="1.7"
                         stroke="{{ request()->routeIs('cart.*') ? 'white' : '#4b5563' }}">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M4 5h2l1.2 9h11.1l1.1-6.5H8.3M10 19.5a.9.9 0 1 1-1.8 0 .9.9 0 0 1 1.8 0zm8 0a.9.9 0 1 1-1.8 0 .9.9 0 0 1 1.8 0z" />
                    </svg>
                    <span>Carrito</span>

                    @if($cartCount > 0)
                        <span class="absolute -top-2 -right-1 bg-red-500 text-white text-[10px] font-bold
                                     w-4 h-4 rounded-full flex items-center justify-center">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>
            </nav>

            {{-- PERFIL DERECHA --}}

            {{-- CUANDO NO HAY SESIÓN (INVITADO) --}}
            @guest
            <div class="relative">
                <button type="button" onclick="toggleUserCard()"
                        class="flex items-center gap-3 px-4 py-2 bg-white border border-slate-200
                               rounded-full shadow-sm hover:shadow-md transition-all">

                    {{-- Avatar genérico --}}
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-pink-500 via-purple-500 to-fuchsia-500
                                flex items-center justify-center text-white font-semibold text-sm shadow">
                        <span class="text-sm">👤</span>
                    </div>

                    {{-- Texto genérico --}}
                    <div class="flex flex-col text-left leading-tight">
                        <span class="text-sm font-semibold text-slate-900">
                            Cuenta
                        </span>
                        <span class="text-xs text-slate-500 -mt-0.5">
                            Inicia sesión o regístrate
                        </span>
                    </div>

                    {{-- Flecha --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-500"
                         viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.25a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z"
                            clip-rule="evenodd" />
                    </svg>
                </button>

                {{-- DROPDOWN INVITADO --}}
                <div id="user-card-dropdown"
                     class="hidden absolute right-0 mt-2 w-56 bg-white border border-slate-200 rounded-xl shadow-lg z-50">
                    <div class="px-4 py-3 border-b border-slate-100">
                        <p class="text-sm font-semibold text-slate-900">Bienvenido a PetCare</p>
                        <p class="text-xs text-slate-500">Accede o crea tu cuenta</p>
                    </div>

                    <a href="{{ route('login') }}"
                       class="block px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">
                        🔑 Iniciar sesión
                    </a>

                    <a href="{{ route('register') }}"
                       class="block px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">
                        📝 Registrarse
                    </a>
                </div>
            </div>
            @endguest

            {{-- CUANDO YA INICIÓ SESIÓN --}}
            @auth
            <div class="relative">
                <button type="button" onclick="toggleUserCard()"
                    class="flex items-center gap-3 px-4 py-2 bg-white border border-slate-200
                           rounded-full shadow-sm hover:shadow-md transition-all">

                    {{-- Generar iniciales correctas --}}
                    @php
                        $full = trim(auth()->user()->name);
                        $parts = explode(' ', $full);
                        $first = $parts[0] ?? '';
                        $last = $parts[1] ?? (count($parts) > 1 ? $parts[count($parts)-1] : '');
                        $initials = strtoupper(substr($first,0,1) . substr($last,0,1));
                    @endphp

                    {{-- Avatar --}}
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-pink-500 via-purple-500 to-fuchsia-500
                                flex items-center justify-center text-white font-semibold text-sm shadow">
                        {{ $initials }}
                    </div>

                    {{-- Nombre + correo --}}
                    <div class="flex flex-col text-left leading-tight">
                        <span class="text-sm font-semibold text-slate-900">
                            {{ auth()->user()->name }}
                        </span>
                        <span class="text-xs text-slate-500 -mt-0.5">
                            {{ auth()->user()->email }}
                        </span>
                    </div>

                    {{-- Flecha --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-500"
                         viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.25a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z"
                            clip-rule="evenodd" />
                    </svg>
                </button>

                {{-- DROPDOWN USUARIO LOGUEADO --}}
                <div id="user-card-dropdown"
                     class="hidden absolute right-0 mt-2 w-56 bg-white border border-slate-200 rounded-xl shadow-lg z-50">
                    <div class="px-4 py-3 border-b border-slate-100">
                        <p class="text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500">{{ auth()->user()->email }}</p>
                    </div>

                    <a href="{{ route('profile') }}" class="block px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">
                        👤 Mi perfil
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full text-left px-4 py-2 text-sm text-red-500 hover:bg-red-50">
                            🚪 Cerrar sesión
                        </button>
                    </form>
                </div>
            </div>
            @endauth

        </div>
    </div>
</header>

<main class="max-w-7xl mx-auto px-6 lg:px-10 py-6">
    @yield('content')
</main>

<script>
function toggleUserCard() {
    const dd = document.getElementById('user-card-dropdown');
    if (dd) dd.classList.toggle('hidden');
}

document.addEventListener('click', function (e) {
    const dd = document.getElementById('user-card-dropdown');
    const trigger = e.target.closest('button[onclick="toggleUserCard()"]');
    if (!trigger && !e.target.closest('#user-card-dropdown')) {
        if (dd) dd.classList.add('hidden');
    }
});
</script>

</body>
</html>
