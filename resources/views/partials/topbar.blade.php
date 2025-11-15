<!-- Alpine.js (si no está ya en tu layout) -->
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<header class="bg-white shadow-sm p-4">
    <div class="flex justify-between items-center">

        <!-- Título de la sección -->
        <div>
            <h2 class="text-xl font-semibold">PetCare</h2>
            <span class="text-sm text-gray-500">Modo Solo Lectura</span>
        </div>

        <!-- Menú de usuario -->
        <div class="relative" x-data="{ open: false }">

            <!-- BOTÓN DEL USUARIO -->
            <button @click="open = !open"
                class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-gray-50 transition">

                <!-- Avatar -->
                <div class="w-10 h-10 bg-purple-600 rounded-full flex items-center justify-center text-white font-bold">
                    {{ strtoupper(substr(Auth::user()->name ?? 'V', 0, 1)) }}
                </div>

                <!-- Nombre y correo -->
                <div class="text-left">
                    <span class="block text-sm font-medium">
                        {{ Auth::check() ? Auth::user()->name : 'Visitante' }}
                    </span>
                    <span class="text-xs text-gray-400">
                        {{ Auth::check() ? Auth::user()->email : 'guest' }}
                    </span>
                </div>

                <!-- Flechita -->
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <!-- DROPDOWN -->
            <div x-show="open" @click.away="open = false" x-transition
                 class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-md border py-2 z-50">

                @if(Auth::check())
                    <p class="px-4 py-2 text-xs text-gray-400 border-b">Mi Cuenta</p>

                    <a href="{{ route('profile') }}"
                       class="block px-4 py-2 text-sm hover:bg-gray-100">
                        👤 Mi Perfil
                    </a>

                    <a href="#" class="block px-4 py-2 text-sm hover:bg-gray-100">
                        💬 Soporte
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                            ↩ Cerrar Sesión
                        </button>
                    </form>

                @else
                    <a href="{{ route('login') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">
                        🔐 Iniciar Sesión
                    </a>

                    <a href="{{ route('register') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">
                        📝 Registrarse
                    </a>
                @endif

            </div>
        </div>

    </div>
</header>
