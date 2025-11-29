{{-- Modal para REGISTRAR nueva mascota --}}
<div id="pet-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg mx-4 p-8 relative">

        {{-- Botón cerrar --}}
        <button type="button"
                onclick="closePetModal()"
                class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
            ✕
        </button>

        <h2 class="text-xl font-semibold text-gray-900 mb-1">
            Registrar Nueva Mascota
        </h2>
        <p class="text-xs text-gray-500 mb-6">
            Completa los datos de tu mascota para llevar un mejor control.
        </p>

        <form action="{{ route('my-pets.store') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            {{-- Foto --}}
            <div class="flex flex-col items-center mb-6">
                <div class="w-24 h-24 rounded-full bg-gradient-to-br from-pink-100 to-purple-100
                            flex items-center justify-center mb-3">
                    <span class="text-3xl text-pink-400">📷</span>
                </div>

                <label class="px-4 py-1.5 text-xs rounded-full border border-pink-300
                               text-pink-600 cursor-pointer hover:bg-pink-50">
                    Subir foto
                    <input type="file" name="image" class="hidden" accept="image/*">
                </label>
            </div>

            {{-- Nombre --}}
            <div class="mb-4">
                <label class="text-xs font-medium text-gray-700">Nombre *</label>
                <input type="text" name="nombre"
                       class="mt-1 w-full rounded-xl border-gray-200 text-sm
                              focus:ring-pink-500 focus:border-pink-500"
                       placeholder="Nombre de tu mascota" required>
            </div>

            {{-- Especie + Género --}}
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="text-xs font-medium text-gray-700">Especie *</label>
                    <select name="especie"
                            class="mt-1 w-full rounded-xl border-gray-200 text-sm
                                   focus:ring-pink-500 focus:border-pink-500" required>
                        <option value="">Selecciona</option>
                        <option value="Perro">Perro</option>
                        <option value="Gato">Gato</option>
                        <option value="Ave">Ave</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>

                <div>
                    <label class="text-xs font-medium text-gray-700">Género</label>
                    <select name="genero"
                            class="mt-1 w-full rounded-xl border-gray-200 text-sm
                                   focus:ring-pink-500 focus:border-pink-500">
                        <option value="">Selecciona</option>
                        <option value="Macho">Macho</option>
                        <option value="Hembra">Hembra</option>
                    </select>
                </div>
            </div>

            {{-- Raza --}}
            <div class="mb-4">
                <label class="text-xs font-medium text-gray-700">Raza</label>
                <input type="text" name="raza"
                       class="mt-1 w-full rounded-xl border-gray-200 text-sm
                              focus:ring-pink-500 focus:border-pink-500"
                       placeholder="Raza o tipo">
            </div>

            {{-- Fecha + Peso --}}
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="text-xs font-medium text-gray-700">Fecha de Nacimiento *</label>
                    <input type="date" name="fecha_nacimiento"
                           class="mt-1 w-full rounded-xl border-gray-200 text-sm
                                  focus:ring-pink-500 focus:border-pink-500"
                           required>
                </div>

                <div>
                    <label class="text-xs font-medium text-gray-700">Peso (kg)</label>
                    <input type="number" step="0.1" min="0"
                           name="peso"
                           class="mt-1 w-full rounded-xl border-gray-200 text-sm
                                  focus:ring-pink-500 focus:border-pink-500"
                           placeholder="0.0">
                </div>
            </div>

            {{-- Color --}}
            <div class="mb-4">
                <label class="text-xs font-medium text-gray-700">Color</label>
                <input type="text" name="color"
                       class="mt-1 w-full rounded-xl border-gray-200 text-sm
                              focus:ring-pink-500 focus:border-pink-500"
                       placeholder="Color o colores">
            </div>

            {{-- Notas --}}
            <div class="mb-6">
                <label class="text-xs font-medium text-gray-700">Notas</label>
                <textarea name="notas" rows="3"
                          class="mt-1 w-full rounded-xl border-gray-200 text-sm
                                 focus:ring-pink-500 focus:border-pink-500"
                          placeholder="Información adicional..."></textarea>
            </div>

            {{-- Botón --}}
            <button type="submit"
                    class="w-full py-2.5 rounded-full bg-gradient-to-r
                           from-pink-500 to-fuchsia-500 text-white text-sm font-semibold
                           hover:from-pink-600 hover:to-fuchsia-600">
                Registrar Mascota
            </button>
        </form>
    </div>
</div>

{{-- JS simple para abrir/cerrar modal --}}
<script>
    function openPetModal() {
        document.getElementById('pet-modal').classList.remove('hidden');
        document.getElementById('pet-modal').classList.add('flex');
    }
    function closePetModal() {
        document.getElementById('pet-modal').classList.add('hidden');
        document.getElementById('pet-modal').classList.remove('flex');
    }
</script>
