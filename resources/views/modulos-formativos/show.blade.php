<x-layout :titulo="$moduloFormativo->nombre" ancho="max-w-3xl">
    <a href="{{ route('modulos-formativos.index') }}" class="self-start text-sm font-medium text-gray-900 underline underline-offset-4">← Módulos formativos</a>

    <x-tarjeta-detalle-modulo-formativo :moduloFormativo="$moduloFormativo" :id="$id" />
</x-layout>
