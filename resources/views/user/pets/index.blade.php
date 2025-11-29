@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-8">

    {{-- Título + botón Nueva --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Mis Mascotas</h1>
            <p class="text-sm text-gray-500">
                Administra tus mascotas y sus vacunas en PetCare.
            </p>
        </div>

        {{-- Botón ir a CREATE --}}
        <a href="{{ route('my-pets.create') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-pink-500 hover:bg-pink-600 text-white text-sm font-semibold shadow-md">
            <span class="text-lg">＋</span>
            Nueva
        </a>
    </div>

    {{-- Mensaje de éxito --}}
    @if (session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabs Mascotas / Vacunas --}}
    <div class="mb-4 flex items-center bg-gray-100 rounded-full p-1 text-sm">
        <button id="tab-btn-mascotas"
                class="flex-1 text-center inline-block w-full py-2 rounded-full bg-white shadow text-gray-800 font-medium"
                onclick="showTab('mascotas')">
            Mascotas ({{ $pets->count() }})
        </button>
        <button id="tab-btn-vacunas"
                class="flex-1 text-center inline-block w-full py-2 rounded-full text-gray-400 font-medium"
                onclick="showTab('vacunas')">
            Vacunas ({{ isset($reminders) ? $reminders->count() : 0 }})
        </button>
    </div>

    {{-- ===================== TAB MASCOTAS ===================== --}}
    <div id="tab-mascotas">
        @if ($pets->isEmpty())
            <div class="bg-gradient-to-br from-pink-50 to-purple-50 border border-pink-100 rounded-3xl h-80 flex flex-col items-center justify-center text-center text-pink-500 mt-3">
                <div class="w-16 h-16 rounded-full bg-white/70 flex items-center justify-center mb-4">
                    <span class="text-3xl">🐾</span>
                </div>
                <p class="font-semibold text-pink-600 text-lg mb-1">Aún no tienes mascotas registradas</p>
                <p class="text-sm text-pink-400 mb-4">Registra a tu primera mascota para empezar.</p>

                <a href="{{ route('my-pets.create') }}"
                   class="px-4 py-2 rounded-full bg-pink-500 hover:bg-pink-600 text-white text-sm shadow">
                    Registrar mascota
                </a>
            </div>
        @else
            {{-- Grid de tarjetas --}}
            <div class="grid md:grid-cols-2 gap-6 mt-2">

                @foreach ($pets as $pet)
                    <div class="bg-gradient-to-br from-pink-50 to-purple-50 rounded-3xl shadow-sm border border-pink-100 flex flex-col">

                        {{-- Foto --}}
                        <div class="h-40 flex items-center justify-center">
                            @if ($pet->image_url)
                                <img src="{{ asset($pet->image_url) }}"
                                     class="w-24 h-24 rounded-full object-cover border-4 border-white shadow">
                            @else
                                <div class="w-16 h-16 rounded-full bg-white/60 flex items-center justify-center">
                                    <span class="text-3xl text-pink-400">🐾</span>
                                </div>
                            @endif
                        </div>

                        {{-- Info --}}
                        <div class="px-8 pb-4">

                            <h2 class="text-lg font-semibold text-gray-900 mb-1">
                                {{ $pet->name }}
                            </h2>

                            <p class="text-xs text-gray-600 mb-3">
                                <span class="inline-block px-3 py-1 mr-2 rounded-full bg-blue-50 text-blue-500 font-semibold uppercase">
                                    {{ $pet->species ?? '—' }}
                                </span>

                                @if($pet->gender)
                                    <span class="inline-block px-3 py-1 rounded-full bg-purple-50 text-purple-500 font-semibold uppercase">
                                        {{ $pet->gender }}
                                    </span>
                                @endif
                            </p>

                            <p class="text-sm text-gray-800">
                                <span class="font-semibold">Raza:</span>
                                {{ $pet->breed ?? '—' }}
                            </p>

                            <p class="text-sm text-gray-800">
                                <span class="font-semibold">Fecha de nacimiento:</span>
                                @if ($pet->birth_date)
                                    {{ \Carbon\Carbon::parse($pet->birth_date)->format('d/m/Y') }}
                                @else
                                    —
                                @endif
                            </p>

                            @if ($pet->birth_date)
                                <p class="text-xs text-gray-500 mt-1">
                                    Edad aproximada:
                                    {{ \Carbon\Carbon::parse($pet->birth_date)->diffForHumans(null, true) }}
                                </p>
                            @endif

                            {{-- Peso --}}
                            <p class="text-sm text-gray-800 mt-2">
                                <span class="font-semibold">Peso (kg):</span>
                                {{ $pet->weight !== null ? $pet->weight : '—' }}
                            </p>

                            {{-- Color --}}
                            <p class="text-sm text-gray-800">
                                <span class="font-semibold">Color:</span>
                                {{ $pet->color ?? '—' }}
                            </p>

                            {{-- Notas --}}
                            <p class="text-sm text-gray-800 mt-2">
                                <span class="font-semibold">Notas:</span>
                                {{ $pet->notes ?? 'Sin notas adicionales' }}
                            </p>

                        </div>

                        {{-- Acciones --}}
                        <div class="px-6 pb-4 pt-2 flex justify-end">
                            <button
                                type="button"
                                onclick="deletePet({{ $pet->id }})"
                                class="px-4 py-1.5 text-xs rounded-full bg-red-50 text-red-600 border border-red-200 hover:bg-red-100">
                                Eliminar
                            </button>

                            <form id="delete-pet-{{ $pet->id }}" 
                                  action="{{ route('my-pets.destroy', $pet->id) }}" 
                                  method="POST" 
                                  class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    </div>
                @endforeach

            </div>

            @if(method_exists($pets, 'links'))
                <div class="mt-6">
                    {{ $pets->links() }}
                </div>
            @endif
        @endif
    </div>

    {{-- ===================== TAB VACUNAS ===================== --}}
    <div id="tab-vacunas" class="hidden">

        {{-- Barra "Agregar recordatorio" --}}
        <div class="mb-3 flex items-center justify-between bg-white rounded-full border border-gray-200 px-5 py-2 text-sm cursor-pointer hover:bg-gray-50"
             onclick="openVaccineModal()">
            <div class="flex items-center gap-2">
                <span class="text-lg">➕</span>
                <span class="font-medium text-gray-700">Agregar Recordatorio de Vacuna</span>
            </div>
            <span class="text-xs text-gray-400">Clic para crear un nuevo recordatorio</span>
        </div>

        @php
            $totalReminders = isset($reminders) ? $reminders->count() : 0;
        @endphp

        @if ($totalReminders === 0)
            <div class="bg-white border border-gray-200 rounded-3xl h-72 flex flex-col items-center justify-center text-center text-blue-500 mt-2">
                <div class="w-16 h-16 rounded-full bg-blue-50 flex items-center justify-center mb-4">
                    <span class="text-3xl">💉</span>
                </div>
                <p class="font-semibold text-gray-700 text-lg mb-1">No hay recordatorios pendientes</p>
                <p class="text-sm text-gray-400 mb-2">Crea un recordatorio para no olvidar la próxima vacuna.</p>
            </div>
        @else
            <div class="bg-white border border-gray-200 rounded-3xl mt-2 p-4 space-y-3">

                @foreach ($reminders as $reminder)
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 border-b last:border-b-0 pb-3 last:pb-0">
                        <div>
                            <p class="text-sm font-semibold text-gray-800">
                                {{ $reminder->vaccine_name }}
                                <span class="text-xs text-gray-400">
                                    — {{ $reminder->pet->name ?? 'Mascota' }}
                                </span>
                            </p>

                            <p class="text-xs text-gray-500 mt-1">
                                📅 {{ \Carbon\Carbon::parse($reminder->date)->format('d/m/Y') }}
                                @if($reminder->time)
                                    · 🕒 {{ \Carbon\Carbon::parse($reminder->time)->format('H:i') }}
                                @endif
                            </p>

                            @if($reminder->notes)
                                <p class="text-xs text-gray-500 mt-1">
                                    📝 {{ $reminder->notes }}
                                </p>
                            @endif
                        </div>

                        <div class="flex items-center gap-2">
                            @if ($reminder->status === 'done')
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                    ✔ Hecho
                                </span>
                            @else
                                <form action="{{ route('vaccine-reminders.complete', $reminder) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-semibold">
                                        ✔ Marcar como hecha
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach

            </div>
        @endif

    </div>
</div>

{{-- =============== MODAL NUEVO RECORDATORIO DE VACUNA =============== --}}
<div id="vaccine-modal-backdrop"
     class="fixed inset-0 bg-black/40 flex items-center justify-center z-40 hidden">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg p-6 relative">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-semibold text-gray-900">Nuevo Recordatorio de Vacuna</h2>
            <button class="text-gray-400 hover:text-gray-600" onclick="closeVaccineModal()">✕</button>
        </div>

        <form action="{{ route('vaccine-reminders.store') }}" method="POST" class="space-y-4">
            @csrf

            {{-- Mascota --}}
            <div>
                <label class="block text-sm font-semibold mb-1">Mascota *</label>
                <select name="pet_id"
                        class="w-full border rounded-xl px-3 py-2.5 text-sm bg-white focus:ring-2 focus:ring-pink-400 focus:outline-none"
                        required>
                    <option value="" disabled selected>Selecciona una mascota</option>
                    @foreach ($pets as $pet)
                        <option value="{{ $pet->id }}">{{ $pet->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Nombre de la vacuna --}}
            <div>
                <label class="block text-sm font-semibold mb-1">Nombre de la Vacuna *</label>
                <input type="text"
                       name="vaccine_name"
                       class="w-full border rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-pink-400 focus:outline-none"
                       placeholder="Ej: Rabia, Parvovirus..."
                       required>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                {{-- Fecha --}}
                <div>
                    <label class="block text-sm font-semibold mb-1">Fecha *</label>
                    <input type="date"
                           name="date"
                           class="w-full border rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-pink-400 focus:outline-none"
                           required>
                </div>

                {{-- Hora --}}
                <div>
                    <label class="block text-sm font-semibold mb-1">Hora</label>
                    <input type="time"
                           name="time"
                           class="w-full border rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-pink-400 focus:outline-none">
                </div>
            </div>

            {{-- Notas --}}
            <div>
                <label class="block text-sm font-semibold mb-1">Notas</label>
                <textarea name="notes"
                          rows="3"
                          class="w-full border rounded-2xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-pink-400 focus:outline-none"
                          placeholder="Información adicional..."></textarea>
            </div>

            <div class="pt-2 flex justify-end gap-3">
                <button type="button"
                        onclick="closeVaccineModal()"
                        class="px-4 py-2 rounded-full border border-gray-300 text-sm text-gray-700 hover:bg-gray-50">
                    Cancelar
                </button>
                <button type="submit"
                        class="px-6 py-2 rounded-full bg-gradient-to-r from-pink-500 to-fuchsia-500 text-white text-sm font-semibold shadow-md hover:from-pink-600 hover:to-fuchsia-600">
                    Crear Recordatorio
                </button>
            </div>
        </form>
    </div>
</div>

{{-- SweetAlert2 + scripts tabs / modal --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function showTab(tab) {
    const tabMascotas = document.getElementById('tab-mascotas');
    const tabVacunas  = document.getElementById('tab-vacunas');
    const btnMascotas = document.getElementById('tab-btn-mascotas');
    const btnVacunas  = document.getElementById('tab-btn-vacunas');

    if (tab === 'mascotas') {
        tabMascotas.classList.remove('hidden');
        tabVacunas.classList.add('hidden');

        btnMascotas.classList.add('bg-white', 'shadow', 'text-gray-800');
        btnMascotas.classList.remove('text-gray-400');

        btnVacunas.classList.remove('bg-white', 'shadow', 'text-gray-800');
        btnVacunas.classList.add('text-gray-400');
    } else {
        tabMascotas.classList.add('hidden');
        tabVacunas.classList.remove('hidden');

        btnVacunas.classList.add('bg-white', 'shadow', 'text-gray-800');
        btnVacunas.classList.remove('text-gray-400');

        btnMascotas.classList.remove('bg-white', 'shadow', 'text-gray-800');
        btnMascotas.classList.add('text-gray-400');
    }
}

// Modal vacunas
function openVaccineModal() {
    document.getElementById('vaccine-modal-backdrop').classList.remove('hidden');
}
function closeVaccineModal() {
    document.getElementById('vaccine-modal-backdrop').classList.add('hidden');
}

// Confirm eliminar mascota
function deletePet(id) {
    Swal.fire({
        title: '¿Eliminar esta mascota?',
        text: "Esta acción eliminará también sus recordatorios.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e11d48',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        background: '#111827',
        color: '#fff',
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-pet-' + id).submit();
        }
    });
}
</script>
@endsection
