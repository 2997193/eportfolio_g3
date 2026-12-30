<x-layout :titulo="'Evidencia ' . $id" ancho="max-w-3xl">
    <a href="{{ route('evidencias.index') }}" class="self-start text-sm font-medium text-gray-900 underline underline-offset-4">← Evidencias</a>

    <article class="flex flex-col items-start gap-4 rounded-3xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="flex flex-wrap items-center gap-3">
            <span class="text-sm text-gray-600">Evidencia {{ $id }}</span>
            <span @class([
                'inline-flex shrink-0 items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset capitalize',
                'bg-green-100 text-green-800 ring-green-600/20' => $evidencia->estado_validacion === 'validada',
                'bg-yellow-100 text-yellow-800 ring-yellow-600/20' => $evidencia->estado_validacion === 'pendiente',
                'bg-red-100 text-red-800 ring-red-600/20' => $evidencia->estado_validacion === 'rechazada',
                'bg-blue-100 text-blue-800 ring-blue-600/20' => $evidencia->estado_validacion === 'asignada',
            ])>{{ $evidencia->estado_validacion }}</span>
        </div>
        <h1 class="text-3xl font-bold">{{ $evidencia->descripcion }}</h1>

        <dl class="grid w-full gap-4 text-sm sm:grid-cols-2">
            <div>
                <dt class="font-medium text-gray-500">Estudiante</dt>
                <dd class="mt-1">
                    @if ($evidencia->estudiante)
                        <a href="{{ route('perfil', $evidencia->estudiante->id) }}" class="font-medium underline underline-offset-4">{{ $evidencia->estudiante->name }}</a>
                    @else
                        Sin estudiante
                    @endif
                </dd>
            </div>
            <div>
                <dt class="font-medium text-gray-500">Tarea</dt>
                <dd class="mt-1">{{ $evidencia->tarea?->observaciones ?? 'Sin tarea' }}</dd>
            </div>
            <div>
                <dt class="font-medium text-gray-500">Enlace</dt>
                <dd class="mt-1"><a href="{{ $evidencia->url }}" target="_blank" rel="noopener" class="break-all font-medium underline underline-offset-4">{{ $evidencia->url }}</a></dd>
            </div>
        </dl>
        @auth
            <a href="{{ route('evidencias.edit', $id) }}" class="inline-flex min-h-11 items-center justify-center rounded-xl px-4 py-2 text-sm font-medium bg-[#cff245] text-black hover:brightness-95">Editar</a>
        @endauth
    </article>
</x-layout>
