<x-layout titulo="Ciclos formativos">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold">Ciclos formativos</h1>
            <p class="mt-1 text-sm text-gray-600">{{ $ciclos->count() }} ciclos</p>
        </div>
        @auth
            <a href="{{ route('ciclos-formativos.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl px-4 py-2 text-sm font-medium bg-[#cff245] text-black hover:brightness-95">Añadir ciclo</a>
        @endauth
    </div>

    <nav class="flex flex-wrap gap-2" aria-label="Filtrar">
        @foreach (['' => 'Todos', 'basico' => 'Básico', 'medio' => 'Medio', 'superior' => 'Superior'] as $valor => $texto)
            <a href="{{ route('ciclos-formativos.index', array_filter(['grado' => $valor])) }}" @class([
                'inline-flex min-h-11 items-center rounded-xl border px-4 py-2 text-sm font-medium',
                'border-gray-900 bg-gray-900 text-white' => request('grado', '') === $valor,
                'border-gray-300 bg-white text-gray-900 hover:bg-gray-50' => request('grado', '') !== $valor,
            ])>{{ $texto }}</a>
        @endforeach
    </nav>

    {{-- estan todos en la página, agrupados por familia. <details> se abre y se cierra sin js --}}
    <div class="flex flex-col gap-3">
        @foreach ($ciclos->groupBy('familia_profesional_id') as $grupo)
            <details class="group overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm" @if ($loop->first) open @endif>
                <summary class="flex min-h-14 cursor-pointer list-none items-center gap-4 px-4 py-3 hover:bg-gray-50 sm:px-6">
                    <span class="w-14 shrink-0 font-mono text-xs font-medium">{{ $grupo->first()->familia?->codigo }}</span>
                    <span class="flex-1 font-semibold lowercase first-letter:uppercase">{{ $grupo->first()->familia?->nombre ?? 'Sin familia' }}</span>
                    <span class="text-sm text-gray-600">{{ $grupo->count() }} {{ $grupo->count() === 1 ? 'ciclo' : 'ciclos' }}</span>
                    <i class="bi bi-chevron-down text-gray-500 transition group-open:rotate-180" aria-hidden="true"></i>
                </summary>
                <ul class="divide-y divide-gray-200 border-t border-gray-200">
                    @foreach ($grupo as $ciclo)
                        <li>
                            <a href="{{ route('ciclos-formativos.show', $ciclo->id) }}" class="flex flex-wrap items-center gap-x-4 gap-y-1 px-4 py-3 text-sm text-gray-900 hover:bg-gray-50 sm:px-6">
                                <span class="w-14 font-mono text-xs text-gray-600">{{ $ciclo->codigo }}</span>
                                <span class="flex-1 basis-48">{{ $ciclo->nombre }}</span>
                                <span @class([
                                    'inline-flex shrink-0 items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset',
                                    'bg-gray-100 text-gray-800 ring-gray-500/10' => $ciclo->grado === 'basico',
                                    'bg-green-100 text-green-800 ring-green-600/20' => $ciclo->grado === 'medio',
                                    'bg-blue-100 text-blue-800 ring-blue-600/20' => $ciclo->grado === 'superior',
                                ])>{{ ['basico' => 'Básico', 'medio' => 'Medio', 'superior' => 'Superior'][$ciclo->grado] ?? $ciclo->grado }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </details>
        @endforeach
    </div>
</x-layout>