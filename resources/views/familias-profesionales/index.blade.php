<x-layout>
    <div class="max-w-4xl mx-auto py-12 px-4 text-gray-900">
        <h1 class="text-3xl font-bold mb-6 text-black">Familias profesionales</h1>
        
        @auth
            <a href="{{ route('familias-profesionales.create') }}"
               class="inline-block mb-6 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                Añadir familia profesional
            </a>
        @endauth

        <div class="mb-6">
            <form action="{{ route('familias-profesionales.index') }}" method="GET" class="flex gap-2">
                <input 
                    type="text" 
                    name="buscar" 
                    value="{{ request('buscar') }}" 
                    placeholder="Buscar familia profesional..." 
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none"
                >
                <button type="submit" 
                        class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    Buscar
                </button>
            </form>

            <p class="mt-2 text-sm text-gray-600">
                Mostrando {{ $familiasProfesionales->count() }} familias profesionales
            </p>
        </div>

        <div class="space-y-4">
            @foreach ($familiasProfesionales as $familia)
                <x-familia-profesional :familia="$familia" :id="$familia->id" />
            @endforeach
        </div>
    </div>
</x-layout>
