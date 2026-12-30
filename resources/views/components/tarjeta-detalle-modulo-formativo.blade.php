@props(['moduloFormativo', 'id'])

<article class="flex flex-col items-start gap-4 rounded-3xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
    <span class="font-mono text-sm text-gray-600">{{ $moduloFormativo->codigo }}</span>
    <h1 class="text-3xl font-bold">{{ $moduloFormativo->nombre }}</h1>
    <p class="text-sm leading-relaxed text-gray-600">{{ $moduloFormativo->descripcion }}</p>

    <dl class="grid w-full gap-4 text-sm sm:grid-cols-2">
        <div>
            <dt class="font-medium text-gray-500">Ciclo</dt>
            <dd class="mt-1">
                @if ($moduloFormativo->ciclo)
                    <a href="{{ route('ciclos-formativos.show', $moduloFormativo->ciclo->id) }}" class="font-medium underline underline-offset-4">{{ $moduloFormativo->ciclo->codigo }} · {{ $moduloFormativo->ciclo->nombre }}</a>
                @else
                    Sin ciclo
                @endif
            </dd>
        </div>
        <div>
            <dt class="font-medium text-gray-500">Docente</dt>
            <dd class="mt-1">{{ $moduloFormativo->docente->name ?? 'Sin docente asignado' }}</dd>
        </div>
        <div>
            <dt class="font-medium text-gray-500">Curso</dt>
            <dd class="mt-1">{{ ['PRIMERO' => 'Primero', 'SEGUNDO' => 'Segundo'][$moduloFormativo->curso_escolar] ?? 'Sin curso' }}</dd>
        </div>
        <div>
            <dt class="font-medium text-gray-500">Horas</dt>
            <dd class="mt-1">{{ $moduloFormativo->horas_totales }}</dd>
        </div>
        <div>
            <dt class="font-medium text-gray-500">Centro</dt>
            <dd class="mt-1">{{ $moduloFormativo->centro ?? 'Sin centro' }}</dd>
        </div>
    </dl>

    @auth
        <a href="{{ route('modulos-formativos.edit', $id) }}" class="inline-flex min-h-11 items-center justify-center rounded-xl px-4 py-2 text-sm font-medium bg-[#cff245] text-black hover:brightness-95">Editar</a>
    @endauth
</article>
