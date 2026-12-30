<x-layout titulo="Evidencias">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold">Listado de evidencias</h1>
            <p class="mt-1 text-sm text-gray-600">{{ $evidencias->count() }} evidencias</p>
        </div>
        @auth
            <a href="{{ route('evidencias.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl px-4 py-2 text-sm font-medium bg-[#cff245] text-black hover:brightness-95">Nueva evidencia</a>
        @endauth
    </div>

    <nav class="flex flex-wrap gap-2" aria-label="Filtrar">
        @foreach (['' => 'Todas'] + array_combine($estados, array_map('ucfirst', $estados)) as $valor => $texto)
            <a href="{{ route('evidencias.index', array_filter(['estado' => $valor])) }}" @class([
                'inline-flex min-h-11 items-center rounded-xl border px-4 py-2 text-sm font-medium',
                'border-gray-900 bg-gray-900 text-white' => request('estado', '') === $valor,
                'border-gray-300 bg-white text-gray-900 hover:bg-gray-50' => request('estado', '') !== $valor,
            ])>{{ $texto }}</a>
        @endforeach
    </nav>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($evidencias as $id => $evidencia)
            <x-evidencia-card :id="$id" :evidencia="$evidencia" />
        @empty
            <p class="text-sm text-gray-600">No hay evidencias con ese estado.</p>
        @endforelse
    </div>
</x-layout>
