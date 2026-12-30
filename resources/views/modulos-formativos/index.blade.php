<x-layout titulo="Módulos formativos">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold">Módulos formativos</h1>
            <p class="mt-1 text-sm text-gray-600">{{ $modulosFormativos->count() }} módulos - {{ $modulosFormativos->sum('horas_totales') }} horas</p>
        </div>
        @auth
            <a href="{{ route('modulos-formativos.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl px-4 py-2 text-sm font-medium bg-[#cff245] text-black hover:brightness-95">Añadir módulo</a>
        @endauth
    </div>

    <nav class="flex flex-wrap gap-2" aria-label="Filtrar">
        @foreach (['' => 'Todos', 'PRIMERO' => 'Primero', 'SEGUNDO' => 'Segundo'] as $valor => $texto)
            <a href="{{ route('modulos-formativos.index', array_filter(['curso' => $valor])) }}" @class([
                'inline-flex min-h-11 items-center rounded-xl border px-4 py-2 text-sm font-medium',
                'border-gray-900 bg-gray-900 text-white' => request('curso', '') === $valor,
                'border-gray-300 bg-white text-gray-900 hover:bg-gray-50' => request('curso', '') !== $valor,
            ])>{{ $texto }}</a>
        @endforeach
    </nav>

    <div class="flex flex-col gap-3">
        @forelse ($modulosFormativos->groupBy('ciclo_formativo_id') as $grupo)
            <details class="group overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm" @if ($loop->first) open @endif>
                <summary class="flex min-h-14 cursor-pointer list-none items-center gap-4 px-4 py-3 hover:bg-gray-50 sm:px-6">
                    <span class="w-14 shrink-0 font-mono text-xs font-medium">{{ $grupo->first()->ciclo?->codigo }}</span>
                    <span class="flex-1 font-semibold">{{ Str::ucfirst(Str::lower($grupo->first()->ciclo?->nombre ?? 'Sin ciclo')) }}</span>
                    <span class="text-sm text-gray-600">{{ $grupo->count() }} módulos</span>
                    <i class="bi bi-chevron-down text-gray-500 transition group-open:rotate-180" aria-hidden="true"></i>
                </summary>
                <ul class="divide-y divide-gray-200 border-t border-gray-200">
                    @foreach ($grupo as $moduloFormativo)
                        <x-tarjeta-lista-modulo-formativo :moduloFormativo="$moduloFormativo" :id="$moduloFormativo->id" />
                    @endforeach
                </ul>
            </details>
        @empty
            <p class="text-sm text-gray-600">Todavía no hay módulos formativos.</p>
        @endforelse
    </div>
</x-layout>
