@extends('layouts.app')

@section('content')

@php
    // Capturar filtros actuales
    $main    = request()->get('main');      // comida, juguetes, etc.
    $animal  = request()->get('animal');
    $edad    = request()->get('edad');
    $peso    = request()->get('peso');
    $talla   = request()->get('talla');
    $tamano  = request()->get('tamano');

    // (Ya no usamos mucho esto, pero lo dejo por si acaso)
    $catalogUrl = function ($params = []) {
        return route('catalog', array_filter([
            'main'   => $params['main']   ?? request()->get('main'),
            'animal' => $params['animal'] ?? request()->get('animal'),
            'edad'   => $params['edad']   ?? request()->get('edad'),
            'peso'   => $params['peso']   ?? request()->get('peso'),
            'talla'  => $params['talla']  ?? request()->get('talla'),
            'tamano' => $params['tamano'] ?? request()->get('tamano'),
        ]));
    };
@endphp

<h1 class="text-4xl font-bold text-slate-900 mb-8">Catálogo de Productos</h1>

{{-- ================================ --}}
{{-- CATEGORÍAS DE ARRIBA --}}
{{-- ================================ --}}
<div class="flex gap-3 mb-6">

    @php
        $mainCategories = [
            'todos'      => ['label'=>'Todos','icon'=>'🌎'],
            'comida'     => ['label'=>'Comida','icon'=>'🍖'],
            'juguetes'   => ['label'=>'Juguetes','icon'=>'🧸'],
            'accesorios' => ['label'=>'Accesorios','icon'=>'🎒'],
            'higiene'    => ['label'=>'Higiene','icon'=>'🧼'],
        ];
    @endphp

    @foreach($mainCategories as $key => $cat)
        <a href="{{ route('catalog', $key === 'todos' ? [] : ['main' => $key]) }}"
           class="px-5 py-2 rounded-full shadow-sm border 
           {{ ($main === $key || ($key==='todos' && !$main)) 
                ? 'bg-pink-600 text-white border-pink-600' 
                : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100' }}">
            <span class="mr-1">{{ $cat['icon'] }}</span> {{ $cat['label'] }}
        </a>
    @endforeach

</div>

{{-- ================================ --}}
{{-- LAYOUT: FILTROS IZQUIERDA + PRODUCTOS DERECHA --}}
{{-- ================================ --}}
<div class="flex gap-8">

    {{-- ====================== --}}
    {{-- SIDEBAR IZQUIERDA     --}}
    {{-- ====================== --}}
    <aside class="w-64 shrink-0 bg-white rounded-2xl shadow-sm border border-slate-100 p-5 h-max sticky top-24">

        <h2 class="text-sm font-semibold text-slate-700 mb-4">Filtros</h2>

        @if(!$main)
            <p class="text-sm text-slate-500">
                Selecciona una categoría arriba para ver filtros.
            </p>
        @endif

        {{-- FORM DE FILTROS (GET) --}}
        <form method="GET" action="{{ route('catalog') }}" id="filters-form">
            {{-- mantener la categoría seleccionada --}}
            @if($main)
                <input type="hidden" name="main" value="{{ $main }}">
            @endif

            {{-- ================= FOOD FILTERS ================= --}}
            @if($main === 'comida')

                {{-- Tipo de Animal --}}
                <p class="text-xs font-semibold text-slate-400 uppercase mb-2">Tipo de animal</p>
                <div class="flex flex-col gap-2 mb-5">
                    @foreach(['perro'=>'Perro','gato'=>'Gato','otros'=>'Otros'] as $key=>$label)
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input
                                type="checkbox"
                                class="filter-check w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500"
                                data-group="animal"
                                name="animal"
                                value="{{ $key }}"
                                {{ $animal === $key ? 'checked' : '' }}
                            >
                            <span class="text-sm {{ $animal === $key ? 'text-purple-600 font-semibold' : 'text-slate-700' }}">
                                {{ $label }}
                            </span>
                        </label>
                    @endforeach
                </div>

                {{-- Edad --}}
                <p class="text-xs font-semibold text-slate-400 uppercase mb-2">Edad</p>
                <div class="flex flex-col gap-2 mb-5">
                    @foreach(['cachorro'=>'Cachorro','adulto'=>'Adulto'] as $key=>$label)
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input
                                type="checkbox"
                                class="filter-check w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500"
                                data-group="edad"
                                name="edad"
                                value="{{ $key }}"
                                {{ $edad === $key ? 'checked' : '' }}
                            >
                            <span class="text-sm {{ $edad === $key ? 'text-purple-600 font-semibold' : 'text-slate-700' }}">
                                {{ $label }}
                            </span>
                        </label>
                    @endforeach
                </div>

                {{-- Peso --}}
                <p class="text-xs font-semibold text-slate-400 uppercase mb-2">Presentación (bolsa)</p>
                <div class="flex flex-col gap-2 mb-5">
                    @foreach([1,5,10,15] as $w)
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input
                                type="checkbox"
                                class="filter-check w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500"
                                data-group="peso"
                                name="peso"
                                value="{{ $w }}"
                                {{ (string)$peso === (string)$w ? 'checked' : '' }}
                            >
                            <span class="text-sm {{ (string)$peso === (string)$w ? 'text-purple-600 font-semibold' : 'text-slate-700' }}">
                                {{ $w }} kg
                            </span>
                        </label>
                    @endforeach
                </div>

            @endif

            {{-- ================= JUGUETES FILTERS ================= --}}
            @if($main === 'juguetes')

                {{-- Mascota --}}
                <p class="text-xs font-semibold text-slate-400 uppercase mb-2">Mascota</p>
                <div class="flex flex-col gap-2 mb-5">
                    @foreach(['perro'=>'Perro','gato'=>'Gato'] as $key=>$label)
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input
                                type="checkbox"
                                class="filter-check w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500"
                                data-group="animal"
                                name="animal"
                                value="{{ $key }}"
                                {{ $animal === $key ? 'checked' : '' }}
                            >
                            <span class="text-sm {{ $animal === $key ? 'text-purple-600 font-semibold' : 'text-slate-700' }}">
                                {{ $label }}
                            </span>
                        </label>
                    @endforeach
                </div>

                {{-- Tamaño --}}
                <p class="text-xs font-semibold text-slate-400 uppercase mb-2">Tamaño del juguete</p>
                <div class="flex flex-col gap-2 mb-5">
                    @foreach(['pequeño'=>'Pequeño','mediano'=>'Mediano','grande'=>'Grande'] as $key=>$label)
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input
                                type="checkbox"
                                class="filter-check w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500"
                                data-group="tamano"
                                name="tamano"
                                value="{{ $key }}"
                                {{ $tamano === $key ? 'checked' : '' }}
                            >
                            <span class="text-sm {{ $tamano === $key ? 'text-purple-600 font-semibold' : 'text-slate-700' }}">
                                {{ $label }}
                            </span>
                        </label>
                    @endforeach
                </div>

            @endif

            {{-- ================= ACCESORIOS FILTERS ================= --}}
            @if($main === 'accesorios')

                {{-- Talla --}}
                <p class="text-xs font-semibold text-slate-400 uppercase mb-2">Talla</p>
                <div class="flex flex-col gap-2 mb-5">
                    @foreach(['XS','S','M','L','XL'] as $size)
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input
                                type="checkbox"
                                class="filter-check w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500"
                                data-group="talla"
                                name="talla"
                                value="{{ $size }}"
                                {{ $talla === $size ? 'checked' : '' }}
                            >
                            <span class="text-sm {{ $talla === $size ? 'text-purple-600 font-semibold' : 'text-slate-700' }}">
                                {{ $size }}
                            </span>
                        </label>
                    @endforeach
                </div>

                {{-- Mascota --}}
                <p class="text-xs font-semibold text-slate-400 uppercase mb-2">Mascota</p>
                <div class="flex flex-col gap-2 mb-5">
                    @foreach(['perro'=>'Perro','gato'=>'Gato'] as $key=>$label)
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input
                                type="checkbox"
                                class="filter-check w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500"
                                data-group="animal"
                                name="animal"
                                value="{{ $key }}"
                                {{ $animal === $key ? 'checked' : '' }}
                            >
                            <span class="text-sm {{ $animal === $key ? 'text-purple-600 font-semibold' : 'text-slate-700' }}">
                                {{ $label }}
                            </span>
                        </label>
                    @endforeach
                </div>

            @endif

            {{-- ================= HIGIENE FILTERS ================= --}}
            @if($main === 'higiene')
                <p class="text-xs font-semibold text-slate-400 uppercase mb-2">Mascota</p>
                <div class="flex flex-col gap-2 mb-5">
                    @foreach(['perro'=>'Perro','gato'=>'Gato'] as $key=>$label)
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input
                                type="checkbox"
                                class="filter-check w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500"
                                data-group="animal"
                                name="animal"
                                value="{{ $key }}"
                                {{ $animal === $key ? 'checked' : '' }}
                            >
                            <span class="text-sm {{ $animal === $key ? 'text-purple-600 font-semibold' : 'text-slate-700' }}">
                                {{ $label }}
                            </span>
                        </label>
                    @endforeach
                </div>
            @endif

        </form>

    </aside>

    {{-- ====================== --}}
    {{-- GRID DE PRODUCTOS      --}}
    {{-- ====================== --}}
    <section class="flex-1">

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            @forelse($products as $product)
                @php
                    $isFavorited = auth()->check() && $product->isFavoritedBy(auth()->user());
                @endphp

                <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100 transition hover:shadow-xl relative">

                    {{-- ❤️ FAVORITO --}}
                    @auth
                        <form action="{{ route('favorites.toggle') }}" method="POST"
                              class="absolute top-3 right-3 z-10">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <button type="submit"
                                    class="bg-white/90 hover:bg-white p-2 rounded-full shadow transition">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="w-6 h-6 {{ $isFavorited ? 'text-red-500' : 'text-gray-600' }}"
                                     viewBox="0 0 24 24"
                                     fill="{{ $isFavorited ? 'currentColor' : 'none' }}"
                                     stroke="currentColor"
                                     stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M4.318 6.318a4.5 4.5 0 016.364 0L12 7.636l1.318-1.318a4.5 4.5 0 116.364 6.364L12 21.364l-7.682-7.682a4.5 4.5 0 010-6.364z"/>
                                </svg>
                            </button>
                        </form>
                    @endauth

                    {{-- Imagen --}}
                    <img src="{{ $product->image_url ? asset($product->image_url) : 'https://placehold.co/600x400' }}"
                         class="w-full h-60 object-cover">

                    {{-- Información --}}
                    <div class="p-4">
                        <span class="inline-block text-xs bg-purple-600 text-white px-3 py-1 rounded-full mb-2">
                            {{ $product->category->name ?? 'Sin categoría' }}
                        </span>

                        <h2 class="text-lg font-semibold text-gray-900">
                            {{ $product->name }}
                        </h2>

                        <p class="text-sm text-gray-500">
                            {{ Str::limit($product->description, 60) }}
                        </p>

                        <div class="flex items-center gap-1 mt-2 text-yellow-500 text-sm">
                            ⭐ 4.5
                        </div>

                        <div class="mt-3">
                            @if ($product->sale_price)
                                <span class="text-xl font-bold text-purple-600">
                                    ${{ number_format($product->sale_price, 2) }}
                                </span>
                                <span class="line-through text-gray-400 ml-2">
                                    ${{ number_format($product->price, 2) }}
                                </span>
                            @else
                                <span class="text-xl font-bold text-gray-900">
                                    ${{ number_format($product->price, 2) }}
                                </span>
                            @endif
                        </div>

                        <div class="mt-4 flex justify-end">
                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                <button
                                    class="flex items-center gap-2 px-4 py-2 bg-pink-600 text-white rounded-lg hover:bg-pink-700 shadow">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                         viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.293 1.293a1 1 0 00.707 1.707H17m0 0a2 2 0 110 4 2 2 0 010-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    Agregar
                                </button>
                            </form>
                        </div>

                    </div>

                </div>
            @empty
                <p class="text-gray-500">No hay productos para mostrar.</p>
            @endforelse

        </div>

    </section>

</div>

{{-- JS: checkboxes se comportan como radio (1 por grupo) pero permiten deseleccionar --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('filters-form');
    const checks = document.querySelectorAll('.filter-check');

    checks.forEach(cb => {
        cb.addEventListener('change', function () {
            const group = this.dataset.group;

            if (this.checked) {
                checks.forEach(other => {
                    if (other !== this && other.dataset.group === group) {
                        other.checked = false;
                    }
                });
            }

            form.submit();
        });
    });
});
</script>

@endsection
