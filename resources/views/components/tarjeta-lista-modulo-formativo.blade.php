@props(['moduloFormativo', 'id'])

<li>
    <a href="{{ route('modulos-formativos.show', $id) }}" class="flex flex-wrap items-center gap-x-4 gap-y-1 px-4 py-3 text-sm text-gray-900 hover:bg-gray-50 sm:px-6">
        <span class="w-14 font-mono text-xs text-gray-600">{{ $moduloFormativo->codigo }}</span>
        <span class="flex-1 basis-48">{{ $moduloFormativo->nombre }}</span>
        <span class="w-20 capitalize text-gray-600">{{ mb_strtolower($moduloFormativo->curso_escolar ?? '') }}</span>
        <span class="w-12 text-right text-gray-600">{{ $moduloFormativo->horas_totales }} h</span>
    </a>
</li>
