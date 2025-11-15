<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>@yield('title', 'PetCare')</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-gradient-to-br from-purple-100 via-pink-50 to-purple-50 flex items-center justify-center">

    {{-- contenedor principal centrado --}}
    <div class="w-full max-w-md px-6">

        {{-- Header superpuesto --}}
        <div class="flex justify-center">
            <div class="bg-white/90 backdrop-blur-md px-8 py-4 rounded-2xl shadow-lg border border-white/30 -translate-y-16 text-center">
                <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900">PetCare</h1>
                <p class="text-sm text-gray-500 mt-1">Tu tienda para el cuidado de mascotas</p>
            </div>
        </div>

        {{-- Card principal --}}
        <div class="bg-white rounded-3xl shadow-2xl border border-gray-100 pt-12 pb-8 px-8">
            @yield('content')
        </div>
    </div>

</body>
</html>
