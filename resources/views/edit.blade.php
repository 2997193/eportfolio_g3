<x-layout titulo="Modificar evidencia" ancho="max-w-2xl">
    <h1 class="text-3xl font-bold">Modificar evidencia {{ $id }}</h1>

    <form action="{{ route('evidencias.update', $id) }}" method="POST" class="flex flex-col gap-5 rounded-3xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        @csrf
        @method('PUT')

        <div>
            <label for="estudiante_id" class="mb-1 block text-sm font-medium">Estudiante (ID)</label>
            <input id="estudiante_id" name="estudiante_id" type="number" value="{{ old('estudiante_id', $evidencia->estudiante_id) }}" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 focus:border-gray-900 focus:outline-none focus:ring-2 focus:ring-[#cff245]">
            @error('estudiante_id')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="tarea_id" class="mb-1 block text-sm font-medium">Tarea (ID)</label>
            <input id="tarea_id" name="tarea_id" type="number" value="{{ old('tarea_id', $evidencia->tarea_id) }}" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 focus:border-gray-900 focus:outline-none focus:ring-2 focus:ring-[#cff245]">
            @error('tarea_id')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="url" class="mb-1 block text-sm font-medium">Dirección (URL)</label>
            <input id="url" name="url" type="url" value="{{ old('url', $evidencia->url) }}" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 focus:border-gray-900 focus:outline-none focus:ring-2 focus:ring-[#cff245]">
            @error('url')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="descripcion" class="mb-1 block text-sm font-medium">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="4" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 focus:border-gray-900 focus:outline-none focus:ring-2 focus:ring-[#cff245]">{{ old('descripcion', $evidencia->descripcion) }}</textarea>
            @error('descripcion')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="estado_validacion" class="mb-1 block text-sm font-medium">Estado de validación</label>
            <select id="estado_validacion" name="estado_validacion" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 focus:border-gray-900 focus:outline-none focus:ring-2 focus:ring-[#cff245]">
                <option value="">Selecciona un estado</option>
                <option value="pendiente" @selected(old('estado_validacion', $evidencia->estado_validacion) == 'pendiente')>Pendiente</option>
                <option value="asignada" @selected(old('estado_validacion', $evidencia->estado_validacion) == 'asignada')>Asignada</option>
                <option value="validada" @selected(old('estado_validacion', $evidencia->estado_validacion) == 'validada')>Validada</option>
                <option value="rechazada" @selected(old('estado_validacion', $evidencia->estado_validacion) == 'rechazada')>Rechazada</option>
            </select>
            @error('estado_validacion')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-wrap gap-3">
            <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-xl px-4 py-2 text-sm font-medium bg-[#cff245] text-black hover:brightness-95">Modificar evidencia</button>
            <a href="{{ route('evidencias.show', $id) }}" class="inline-flex min-h-11 items-center justify-center rounded-xl px-4 py-2 text-sm font-medium border border-gray-300 bg-white text-gray-900 hover:bg-gray-50">Cancelar</a>
        </div>
    </form>
</x-layout>
