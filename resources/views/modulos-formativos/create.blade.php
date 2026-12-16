<x-layout>
    <h1 class="mb-6 text-3xl font-bold">Nuevo módulo formativo</h1>

    <form action="{{ route('modulos-formativos.store') }}"
          method="POST"
          class="max-w-md space-y-4 rounded-3xl border border-gray-200 bg-white p-8 shadow-sm">
        @csrf

        @if ($errors->any())
            <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>
                            <i class="bi bi-x-circle-fill mt-0.5" aria-hidden="true"></i>
                            {{ $error }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div>
            <label for="codigo_ciclo" class="mb-1 block text-sm font-medium text-gray-900">
                Código de ciclo
            </label>
            <input type="text"
                   name="codigo_ciclo"
                   id="codigo_ciclo"
                   value="{{ old('codigo_ciclo') }}"
                   class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 placeholder-gray-400 focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-300">
            @error('codigo_ciclo')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="nombre" class="mb-1 block text-sm font-medium text-gray-900">
                Nombre
            </label>
            <input type="text"
                   name="nombre"
                   id="nombre"
                   value="{{ old('nombre') }}"
                   class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 placeholder-gray-400 focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-300">
            @error('nombre')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="codigo" class="mb-1 block text-sm font-medium text-gray-900">
                Código del módulo
            </label>
            <input type="text"
                   name="codigo"
                   id="codigo"
                   value="{{ old('codigo') }}"
                   class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 placeholder-gray-400 focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-300">
            @error('codigo')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="horas_totales" class="mb-1 block text-sm font-medium text-gray-900">
                Horas totales
            </label>
            <input type="number"
                   name="horas_totales"
                   id="horas_totales"
                   value="{{ old('horas_totales') }}"
                   class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 placeholder-gray-400 focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-300">
            @error('horas_totales')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="curso_escolar" class="mb-1 block text-sm font-medium text-gray-900">
                Curso escolar
            </label>
            <select name="curso_escolar"
                    id="curso_escolar"
                    class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-300">
                <option value="">seleccione</option>
                <option value="PRIMERO" @selected(old('curso_escolar') == 'PRIMERO')>
                    Primero
                </option>
                <option value="SEGUNDO" @selected(old('curso_escolar') == 'SEGUNDO')>
                    Segundo
                </option>
            </select>
            @error('curso_escolar')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="centro" class="mb-1 block text-sm font-medium text-gray-900">
                Centro escolar
            </label>
            <input type="text"
                   name="centro"
                   id="centro"
                   value="{{ old('centro', config('eportfolio.centro')) }}"
                   class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 placeholder-gray-400 focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-300">
            @error('centro')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="descripcion" class="mb-1 block text-sm font-medium text-gray-900">
                Descripción
            </label>
            <textarea name="descripcion"
                      id="descripcion"
                      rows="10"
                      class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 placeholder-gray-400 focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-300">{{ old('descripcion') }}</textarea>
            @error('descripcion')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
                class="bg-[#cff245] px-4 py-2 text-black rounded-xl text-sm font-medium">
            Añadir módulo formativo
        </button>
    </form>
</x-layout>