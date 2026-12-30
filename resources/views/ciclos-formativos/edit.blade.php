<x-layout titulo="Modificar ciclo formativo" ancho="max-w-2xl">
    <h1 class="text-3xl font-bold">Modificar ciclo formativo {{ $id }}</h1>

    <form action="{{ route('ciclos-formativos.update', $id) }}" method="POST" class="flex flex-col gap-5 rounded-3xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        @csrf
        @method('PUT')

        <div>
            <label for="nombre" class="mb-1 block text-sm font-medium">Nombre</label>
            <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $ciclo->nombre) }}" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 focus:border-gray-900 focus:outline-none focus:ring-2 focus:ring-[#cff245]">
            @error('nombre')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="codigo" class="mb-1 block text-sm font-medium">Código</label>
            <input id="codigo" name="codigo" type="text" value="{{ old('codigo', $ciclo->codigo) }}" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 focus:border-gray-900 focus:outline-none focus:ring-2 focus:ring-[#cff245]">
            @error('codigo')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="codigo_familia" class="mb-1 block text-sm font-medium">Código de familia</label>
            <input id="codigo_familia" name="codigo_familia" type="text" value="{{ old('codigo_familia', $ciclo->familia?->codigo) }}" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 focus:border-gray-900 focus:outline-none focus:ring-2 focus:ring-[#cff245]">
            @error('codigo_familia')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="grado" class="mb-1 block text-sm font-medium">Grado</label>
            <select id="grado" name="grado" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 focus:border-gray-900 focus:outline-none focus:ring-2 focus:ring-[#cff245]">
                <option value="">Selecciona un grado</option>
                <option value="basico" @selected(old('grado', $ciclo->grado) == 'basico')>Básico</option>
                <option value="medio" @selected(old('grado', $ciclo->grado) == 'medio')>Medio</option>
                <option value="superior" @selected(old('grado', $ciclo->grado) == 'superior')>Superior</option>
            </select>
            @error('grado')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="descripcion" class="mb-1 block text-sm font-medium">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="4" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 focus:border-gray-900 focus:outline-none focus:ring-2 focus:ring-[#cff245]">{{ old('descripcion', $ciclo->descripcion) }}</textarea>
            @error('descripcion')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-wrap gap-3">
            <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-xl px-4 py-2 text-sm font-medium bg-[#cff245] text-black hover:brightness-95">Modificar ciclo formativo</button>
            <a href="{{ route('ciclos-formativos.show', $id) }}" class="inline-flex min-h-11 items-center justify-center rounded-xl px-4 py-2 text-sm font-medium border border-gray-300 bg-white text-gray-900 hover:bg-gray-50">Cancelar</a>
        </div>
    </form>
</x-layout>