<x-layout>
    <div class="max-w-7xl mx-auto p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Listado de evidencias</h1>
            @auth
                <a href="{{ route('evidencias.create') }}" class="px-4 py-2 bg-[#cff245] text-black rounded-lg text-sm font-medium">
                    Nueva evidencia
                </a>
            @endauth
        </div>

        <div class="flex flex-wrap items-center gap-2 mb-6">
            <p class="text-sm text-gray-700 mr-2">{{ count($evidencias) }} evidencias</p>
            <a href="{{ request()->fullUrlWithoutQuery('estado') }}"
               class="px-3 py-1 rounded-lg text-sm {{ request('estado') ? 'bg-gray-100' : 'bg-[#cff245]' }}">
                Todas
            </a>
            @foreach ($estados as $estado)
                <a href="{{ request()->fullUrlWithQuery(['estado' => $estado]) }}"
                   class="px-3 py-1 rounded-lg text-sm {{ request('estado') === $estado ? 'bg-[#cff245]' : 'bg-gray-100' }}">
                    {{ ucfirst($estado) }}
                </a>
            @endforeach
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($evidencias as $id => $evidencia)
                <x-evidencia-card :id="$id" :evidencia="$evidencia" />
            @endforeach
        </div>
    </div>
</x-layout>
