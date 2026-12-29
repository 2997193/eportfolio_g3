{{--
    el layout de todas las vistas en ancho lo dejo como la guía de estilos: max-w-4xl en listados, max-w-3xl en detalles y max-w-2xl en formularios, cualquier sugerenecia podemos cambiarlo
--}}
@props(['titulo' => null, 'ancho' => 'max-w-4xl'])

<x-sendit.layout :titulo="$titulo">
    <x-slot:cabecera>{{ $cabecera ?? '' }}</x-slot:cabecera>

    <div class="mx-auto flex w-full flex-col gap-6 {{ $ancho }}">
        @if (session('mensaje'))
            <div class="flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800" role="status">
                <i class="bi bi-check-circle-fill mt-0.5" aria-hidden="true"></i>
                <span>{{ session('mensaje') }}</span>
            </div>
        @endif

        {{ $slot }}
    </div>
</x-sendit.layout>
