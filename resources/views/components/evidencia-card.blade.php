@props(['id', 'evidencia'])

<a href="{{ route('evidencias.show', $id) }}" class="flex flex-col items-start gap-3 rounded-xl border border-gray-200 bg-white p-4 text-gray-900 shadow-sm transition hover:shadow-md">
    <span @class([
        'inline-flex shrink-0 items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset capitalize',
        'bg-green-100 text-green-800 ring-green-600/20' => $evidencia->estado_validacion === 'validada',
        'bg-yellow-100 text-yellow-800 ring-yellow-600/20' => $evidencia->estado_validacion === 'pendiente',
        'bg-red-100 text-red-800 ring-red-600/20' => $evidencia->estado_validacion === 'rechazada',
        'bg-blue-100 text-blue-800 ring-blue-600/20' => $evidencia->estado_validacion === 'asignada',
    ])>{{ $evidencia->estado_validacion }}</span>
    <span class="flex-1 text-lg font-medium leading-snug">{{ $evidencia->descripcion }}</span>
    <span class="text-sm text-gray-600">{{ $evidencia->estudiante?->name }}</span>
</a>
