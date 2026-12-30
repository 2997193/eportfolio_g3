<x-layout titulo="Familias profesionales">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold">Familias profesionales</h1>
            <p class="mt-1 text-sm text-gray-600">{{ $familiasProfesionales->count() }} familias</p>
        </div>
        @auth
            <a href="{{ route('familias-profesionales.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl px-4 py-2 text-sm font-medium bg-[#cff245] text-black hover:brightness-95">Añadir familia</a>
        @endauth
    </div>

    <form action="{{ route('familias-profesionales.index') }}" method="GET" role="search" class="flex gap-2">
        <label for="buscar" class="sr-only">Buscar familia profesional</label>
        <input id="buscar" name="buscar" type="search" value="{{ request('buscar') }}" placeholder="Buscar familia profesional" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 focus:border-gray-900 focus:outline-none focus:ring-2 focus:ring-[#cff245]">
        <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-xl px-4 py-2 text-sm font-medium border border-gray-300 bg-white text-gray-900 hover:bg-gray-50">Buscar</button>
    </form>

    <div class="grid gap-3 md:grid-cols-2">
        @forelse ($familiasProfesionales as $familia)
            <x-familia-profesional :familia="$familia" :id="$familia->id" />
        @empty
            <p class="text-sm text-gray-600">No hay ninguna familia con ese nombre.</p>
        @endforelse
    </div>
</x-layout>
