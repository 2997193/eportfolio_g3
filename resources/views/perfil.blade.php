<x-layout titulo="Perfil" ancho="max-w-3xl">
    <div>
        <h1 class="text-3xl font-bold">
            @isset($id)
                Perfil del usuario {{ $id }}
            @else
                Mi perfil
            @endisset
        </h1>
        @if ($usuario)
            <p class="mt-1 text-gray-600">{{ $usuario->name }}</p>
        @endif
    </div>

    @if ($usuario)
        <section class="overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-sm">
            <div class="flex items-baseline justify-between gap-4 px-4 py-5 sm:px-6">
                <h2 class="text-xl font-bold">Módulos matriculados</h2>
                <span class="text-sm text-gray-600">{{ $usuario->modulosMatriculados->sum('horas_totales') }} h</span>
            </div>
            <ul class="divide-y divide-gray-200 border-t border-gray-200">
                @forelse ($usuario->modulosMatriculados as $modulo)
                    <li>
                        <a href="{{ route('modulos-formativos.show', $modulo->id) }}" class="flex flex-wrap items-center gap-x-4 gap-y-1 px-4 py-3 text-sm text-gray-900 hover:bg-gray-50 sm:px-6">
                            <span class="flex-1">{{ $modulo->nombre }}</span>
                            <span class="text-gray-600">{{ $modulo->horas_totales }} h</span>
                        </a>
                    </li>
                @empty
                    <li class="px-4 py-3 text-sm text-gray-600 sm:px-6">No tiene módulos matriculados.</li>
                @endforelse
            </ul>
        </section>
    @else
        <div class="flex flex-col items-start gap-4 rounded-3xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            <p class="text-sm text-gray-600">No hay usuario identificado.</p>
            <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl px-4 py-2 text-sm font-medium bg-[#cff245] text-black hover:brightness-95">Entrar</a>
        </div>
    @endif
</x-layout>
