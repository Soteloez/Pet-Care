<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetCare</title>
    @vite('resources/css/app.css')
     <script src="https://kit.fontawesome.com/a2d9d6bc6d.js" crossorigin="anonymous"></script>
     <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

</head>
<body class="bg-gray-100">
    <div class="flex h-screen">

        <!-- 1. El Menú Lateral -->
        @include('partials.sidebar')

        <!-- 2. El Contenedor Principal -->
        <div class="flex-1 flex flex-col overflow-hidden">

            <!-- 2.1 LA BARRA SUPERIOR -->
            @include('partials.topbar')

            <!-- 2.2 El Contenido (EL HUECO) -->
            <main class="flex-1 overflow-y-auto p-8">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
