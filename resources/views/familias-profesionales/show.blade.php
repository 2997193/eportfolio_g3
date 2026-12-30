<x-layout :titulo="$familia->codigo" ancho="max-w-3xl">
    <a href="{{ route('familias-profesionales.index') }}" class="self-start text-sm font-medium text-gray-900 underline underline-offset-4">← Familias profesionales</a>

    <article class="flex flex-col items-start gap-4 rounded-3xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        <span class="font-mono text-sm text-gray-600">{{ $familia->codigo }}</span>
        <h1 class="text-3xl font-bold lowercase first-letter:uppercase">{{ $familia->nombre }}</h1>
        <p class="text-sm leading-relaxed text-gray-600">{{ $familia->descripcion }}</p>
        @auth
            <a href="{{ route('familias-profesionales.edit', $id) }}" class="inline-flex min-h-11 items-center justify-center rounded-xl px-4 py-2 text-sm font-medium bg-[#cff245] text-black hover:brightness-95">Editar</a>
        @endauth
    </article>

    <section class="overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-sm">
        <div class="flex items-baseline justify-between gap-4 px-4 py-5 sm:px-6">
            <h2 class="text-xl font-bold">Ciclos formativos</h2>
            <span class="text-sm text-gray-600">{{ $familia->ciclos->count() }}</span>
        </div>
        <ul class="divide-y divide-gray-200 border-t border-gray-200">
            @forelse ($familia->ciclos as $ciclo)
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
            @empty
                <li class="px-4 py-3 text-sm text-gray-600 sm:px-6">Esta familia no tiene ciclos.</li>
            @endforelse
        </ul>
    </section>
</x-layout>
