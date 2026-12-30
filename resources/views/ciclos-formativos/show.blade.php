<x-layout :titulo="$ciclo->nombre" ancho="max-w-3xl">
    <a href="{{ route('ciclos-formativos.index') }}" class="self-start text-sm font-medium text-gray-900 underline underline-offset-4">← Ciclos formativos</a>

    <article class="flex flex-col items-start gap-4 rounded-3xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="flex flex-wrap items-center gap-3">
            <span class="font-mono text-sm text-gray-600">{{ $ciclo->codigo }}</span>
            <span @class([
                'inline-flex shrink-0 items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset',
                'bg-gray-100 text-gray-800 ring-gray-500/10' => $ciclo->grado === 'basico',
                'bg-green-100 text-green-800 ring-green-600/20' => $ciclo->grado === 'medio',
                'bg-blue-100 text-blue-800 ring-blue-600/20' => $ciclo->grado === 'superior',
            ])>{{ ['basico' => 'Básico', 'medio' => 'Medio', 'superior' => 'Superior'][$ciclo->grado] ?? $ciclo->grado }}</span>
        </div>
        <h1 class="text-3xl font-bold">{{ $ciclo->nombre }}</h1>
        <p class="text-sm leading-relaxed text-gray-600">{{ $ciclo->descripcion }}</p>

        <dl class="flex flex-wrap gap-x-12 gap-y-4 text-sm">
            <div>
                <dt class="font-medium text-gray-500">Familia</dt>
                <dd class="mt-1">
                    @if ($ciclo->familia)
                        <a href="{{ route('familias-profesionales.show', $ciclo->familia->id) }}" class="font-medium underline underline-offset-4">{{ $ciclo->familia->codigo }} · {{ $ciclo->familia->nombre }}</a>
                    @else
                        Sin familia
                    @endif
                </dd>
            </div>
            <div>
                <dt class="font-medium text-gray-500">Módulos</dt>
                <dd class="mt-1">{{ $ciclo->modulos->count() }}</dd>
            </div>
            <div>
                <dt class="font-medium text-gray-500">Horas</dt>
                <dd class="mt-1">{{ $ciclo->modulos->sum('horas_totales') }}</dd>
            </div>
        </dl>
        @auth
            <a href="{{ route('ciclos-formativos.edit', $id) }}" class="inline-flex min-h-11 items-center justify-center rounded-xl px-4 py-2 text-sm font-medium bg-[#cff245] text-black hover:brightness-95">Editar</a>
        @endauth
    </article>

    {{-- Los módulos ya vienen cargados: agruparlos aquí no hace más consultas --}}
    <div class="grid items-start gap-6 md:grid-cols-2">
        @forelse ($ciclo->modulos->groupBy('curso_escolar') as $curso => $modulos)
            <section class="overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-sm">
                <div class="flex items-baseline justify-between gap-4 px-4 py-5 sm:px-6">
                    <h2 class="text-xl font-bold capitalize">{{ mb_strtolower($curso ?: 'Sin curso') }}</h2>
                    <span class="text-sm text-gray-600">{{ $modulos->sum('horas_totales') }} h</span>
                </div>
                <ul class="divide-y divide-gray-200 border-t border-gray-200">
                    @foreach ($modulos as $modulo)
                        <li>
                            <a href="{{ route('modulos-formativos.show', $modulo->id) }}" class="flex flex-wrap items-center gap-x-4 gap-y-1 px-4 py-3 text-sm text-gray-900 hover:bg-gray-50 sm:px-6">
                                <span class="flex-1">{{ $modulo->nombre }}</span>
                                <span class="text-gray-600">{{ $modulo->horas_totales }} h</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @empty
            <p class="text-sm text-gray-600">Este ciclo no tiene módulos.</p>
        @endforelse
    </div>
</x-layout>