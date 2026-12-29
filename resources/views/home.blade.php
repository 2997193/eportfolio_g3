<x-layout titulo="Portada del ePortfolio" ancho="max-w-5xl">
    <x-slot:cabecera>
        <section class="bg-[#0d0e11] px-4 py-20 text-white">
            <div class="mx-auto flex max-w-5xl flex-col items-start gap-6">
                <h1 class="max-w-xl text-balance text-5xl font-semibold tracking-tighter">Lo que aprendemos, paso a paso</h1>
                <p class="max-w-md text-gray-400">
                    El ePortfolio reúne las evidencias de cada estudiante y las une con su módulo, su ciclo y su familia profesional.
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('evidencias.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl px-4 py-2 text-sm font-medium bg-[#cff245] text-black hover:brightness-95">Ver evidencias</a>
                    <a href="{{ route('ciclos-formativos.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl px-4 py-2 text-sm font-medium border border-gray-700 text-white hover:border-gray-500">Ver los ciclos</a>
                </div>
            </div>
        </section>
    </x-slot:cabecera>

    <p class="text-lg text-gray-700">
        Explora los diferentes aspectos del ePortfolio para conocer más sobre las familias profesionales, los ciclos formativos, los módulos y las evidencias.
    </p>

    <h2 class="text-3xl font-semibold tracking-tight">Cuatro sitios donde mirar</h2>

    <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['familias-profesionales.index', 'bi-diagram-3', 'Familias', 'Las ramas de la FP'],
            ['ciclos-formativos.index', 'bi-mortarboard', 'Ciclos', 'Básico, medio y superior'],
            ['modulos-formativos.index', 'bi-journal-text', 'Módulos', 'Horas, curso y docente'],
            ['evidencias.index', 'bi-patch-check', 'Evidencias', 'Lo que entrega cada estudiante'],
        ] as [$ruta, $icono, $nombre, $texto])
            <li>
                <a href="{{ route($ruta) }}" class="flex h-full flex-col gap-2 rounded-3xl border border-gray-200 bg-white p-8 shadow-sm transition hover:shadow-md">
                    <i class="bi {{ $icono }} text-3xl" aria-hidden="true"></i>
                    <span class="text-xl font-bold">{{ $nombre }}</span>
                    <span class="text-sm text-gray-600">{{ $texto }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</x-layout>