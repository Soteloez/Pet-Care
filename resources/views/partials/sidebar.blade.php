<aside class="w-64 bg-white shadow h-screen p-6">
    <h2 class="text-xl font-bold mb-6 text-green-600">Menú Usuario</h2>

    <nav class="space-y-3">

        {{-- HOME --}}
        <a href="{{ route('home') }}"
           class="block p-3 rounded-lg hover:bg-gray-100
           {{ request()->routeIs('home') ? 'bg-gray-200 font-bold' : '' }}">
            🏠 Home
        </a>

        {{-- PERFIL --}}
        <a href="{{ route('profile') }}"
           class="block p-3 rounded-lg hover:bg-gray-100
           {{ request()->routeIs('profile*') ? 'bg-gray-200 font-bold' : '' }}">
            👤 Mi Perfil
        </a>

        {{-- MASCOTAS --}}
        <a href="{{ route('my-pets.index') }}"
           class="block p-3 rounded-lg hover:bg-green-100
           {{ request()->routeIs('my-pets.*') ? 'bg-green-200 font-bold text-green-700' : '' }}">
            🐶 Mis Mascotas
        </a>

        {{-- CATÁLOGO --}}
        <a href="{{ route('catalog') }}"
           class="block p-3 rounded-lg hover:bg-purple-100
           {{ request()->routeIs('catalog') ? 'bg-purple-200 font-bold text-purple-700' : '' }}">
            🛍️ Catálogo
        </a>

        {{-- CARRITO --}}
        <a href="{{ route('cart.index') }}"
           class="block p-3 rounded-lg hover:bg-yellow-100 flex items-center justify-between
           {{ request()->routeIs('cart.*') ? 'bg-yellow-200 font-bold text-yellow-700' : '' }}">

            <span>🛒 Carrito</span>

            @php
                $cartCount = count(session('cart', []));
            @endphp

            @if ($cartCount > 0)
                <span class="px-2 py-1 bg-red-500 text-white text-xs rounded-full">
                    {{ $cartCount }}
                </span>
            @endif
        </a>

        {{-- PEDIDOS --}}
        <a href="{{ route('orders.index') }}"
           class="block p-3 rounded-lg hover:bg-blue-100
           {{ request()->routeIs('orders.*') ? 'bg-blue-200 font-bold text-blue-700' : '' }}">
            📦 Mis Pedidos
        </a>

    </nav>
</aside>
