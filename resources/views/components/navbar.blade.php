{{-- idea sacada de otra pagina web y he buscado el como hacerlo, econtre este ejemplo y he solicitado ayuda a Copilot para qeu lo autocomplete segun nuestras necesidades --}}
{{-- https://stackoverflow.com/questions/61452808/setting-active-class-for-menu-items-dynamically-in-laravel --}}
{{-- https://stackoverflow.com/questions/71970860/reusable-nav-link-with-icon-component-in-laravel-blade --}}
{{-- https://stackoverflow.com/questions/65520497/how-to-mark-a-parent-menu-as-active-if-any-of-its-child-is-active-using-laravel --}}
@foreach ([
    'familias-profesionales' => 'Familias',
    'ciclos-formativos' => 'Ciclos',
    'modulos-formativos' => 'Módulos',
    'evidencias' => 'Evidencias',
] as $recurso => $texto)
    @php($activo = request()->routeIs("{$recurso}.*"))
    <a href="{{ route("{$recurso}.index") }}"
        @if ($activo) aria-current="page" @endif
        @class([
            'inline-flex min-h-11 items-center border-b-2 text-sm transition hover:text-white',
            'border-[#cff245] text-white' => $activo,
            'border-transparent text-gray-400' => ! $activo,
        ])>{{ $texto }}</a>
@endforeach
