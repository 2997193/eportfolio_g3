<x-layout titulo="Nuevo módulo formativo" ancho="max-w-2xl">
    <h1 class="text-3xl font-bold">Nuevo módulo formativo</h1>

    <form action="{{ route('modulos-formativos.store') }}" method="POST" class="flex flex-col gap-5 rounded-3xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        @csrf

        <div>
            <label for="codigo_ciclo" class="mb-1 block text-sm font-medium">Código de ciclo</label>
            <input id="codigo_ciclo" name="codigo_ciclo" type="text" value="{{ old('codigo_ciclo') }}" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 focus:border-gray-900 focus:outline-none focus:ring-2 focus:ring-[#cff245]">
            @error('codigo_ciclo')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="nombre" class="mb-1 block text-sm font-medium">Nombre</label>
            <input id="nombre" name="nombre" type="text" value="{{ old('nombre') }}" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 focus:border-gray-900 focus:outline-none focus:ring-2 focus:ring-[#cff245]">
            @error('nombre')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="codigo" class="mb-1 block text-sm font-medium">Código del módulo</label>
            <input id="codigo" name="codigo" type="text" value="{{ old('codigo') }}" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 focus:border-gray-900 focus:outline-none focus:ring-2 focus:ring-[#cff245]">
            @error('codigo')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="horas_totales" class="mb-1 block text-sm font-medium">Horas totales</label>
            <input id="horas_totales" name="horas_totales" type="number" value="{{ old('horas_totales') }}" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 focus:border-gray-900 focus:outline-none focus:ring-2 focus:ring-[#cff245]">
            @error('horas_totales')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="curso_escolar" class="mb-1 block text-sm font-medium">Curso escolar</label>
            <select id="curso_escolar" name="curso_escolar" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 focus:border-gray-900 focus:outline-none focus:ring-2 focus:ring-[#cff245]">
                <option value="">Selecciona un curso</option>
                <option value="PRIMERO" @selected(old('curso_escolar') == 'PRIMERO')>Primero</option>
                <option value="SEGUNDO" @selected(old('curso_escolar') == 'SEGUNDO')>Segundo</option>
            </select>
            @error('curso_escolar')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="centro" class="mb-1 block text-sm font-medium">Centro</label>
            <input id="centro" name="centro" type="text" value="{{ old('centro', config('eportfolio.centro')) }}" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 focus:border-gray-900 focus:outline-none focus:ring-2 focus:ring-[#cff245]">
            @error('centro')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="descripcion" class="mb-1 block text-sm font-medium">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="4" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 focus:border-gray-900 focus:outline-none focus:ring-2 focus:ring-[#cff245]">{{ old('descripcion') }}</textarea>
            @error('descripcion')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-wrap gap-3">
            <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-xl px-4 py-2 text-sm font-medium bg-[#cff245] text-black hover:brightness-95">Añadir módulo formativo</button>
            <a href="{{ route('modulos-formativos.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl px-4 py-2 text-sm font-medium border border-gray-300 bg-white text-gray-900 hover:bg-gray-50">Cancelar</a>
        </div>
    </form>
</x-layout>