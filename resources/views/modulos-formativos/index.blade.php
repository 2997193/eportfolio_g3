<x-layout titulo="Módulos formativos">

    <div class="mb-6 flex items-center justify-end gap-2">
        <p class="rounded-xl bg-[#cff245] px-4 py-2 text-sm font-medium text-black"> {{ $modulosFormativos->count() }} módulos - {{ $modulosFormativos->sum('horas_totales') }} horas </p>

        @auth
            <a href="{{ route('modulos-formativos.create') }}" class="rounded-xl bg-[#cff245] px-4 py-2 text-sm font-medium text-black"> Añadir módulo formativo </a>
        @endauth
    </div>      
    <ul class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($modulosFormativos as $moduloFormativo)
        <x-tarjeta-lista-modulo-formativo :moduloFormativo="$moduloFormativo" :id="$moduloFormativo->id" />
    @empty
        <li>Todavía no hay Módulos formativos.</li>
    @endforelse
    </ul>
</x-layout>
