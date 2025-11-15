<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | PetCare</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <!-- SIDEBAR FIJO -->
    <aside class="fixed top-0 left-0 w-64 h-screen bg-white shadow-xl border-r border-gray-200 p-6 overflow-y-auto z-40">

        <h1 class="text-3xl font-extrabold text-blue-600 mb-10 tracking-tight">
            Admin Panel
        </h1>

        <nav class="space-y-3 text-lg">

            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}"
                class="block p-3 rounded-xl hover:bg-blue-50 transition
                {{ request()->routeIs('admin.dashboard') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-700' }}">
                📊 Dashboard
            </a>

            <!-- Productos CRUD -->
            <a href="{{ route('admin.products.index') }}"
                class="block p-3 rounded-xl hover:bg-blue-50 transition
                {{ request()->routeIs('admin.products*') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-700' }}">
                🛒 Productos
            </a>

            <!-- Pedidos Admin -->
            <a href="{{ route('admin.orders.index') }}"
                class="block p-3 rounded-xl hover:bg-blue-50 transition
                {{ request()->routeIs('admin.orders*') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-700' }}">
                📦 Pedidos
            </a>

            <!-- Configuración -->
            <a href="{{ route('admin.settings') }}"
                class="block p-3 rounded-xl hover:bg-blue-50 transition
                {{ request()->routeIs('admin.settings') ? 'bg-blue-100 text-blue-600 font-semibold' : 'text-gray-700' }}">
                ⚙️ Configuración
            </a>

        </nav>
    </aside>

    <!-- TOPBAR FIJO -->
    <header class="fixed top-0 left-64 right-0 h-20 bg-white border-b shadow-sm flex items-center justify-end px-8 z-30">

        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open"
                    class="flex items-center gap-3 bg-gray-50 hover:bg-gray-100 p-2 px-4 rounded-xl shadow-sm transition">

                <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=3b82f6&color=fff"
                    class="w-10 h-10 rounded-full shadow">

                <span class="font-semibold text-gray-700 capitalize">
                    {{ Auth::user()->name }}
                </span>

                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div x-show="open" @click.away="open = false"
                 class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border p-2 z-50">

                <a href="{{ route('profile') }}" class="block px-4 py-2 rounded-lg hover:bg-gray-100 text-gray-700">
                    Perfil
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="w-full text-left px-4 py-2 rounded-lg hover:bg-red-100 text-red-600">
                        Cerrar sesión
                    </button>
                </form>

            </div>
        </div>
    </header>

    <!-- CONTENIDO -->
    <main class="pt-24 px-10 ml-64">
        @yield('content')
    </main>

    <script src="//unpkg.com/alpinejs" defer></script>
</body>
</html>
