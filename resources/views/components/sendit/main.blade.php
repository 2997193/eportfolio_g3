<main class="flex-1">
    {{-- opcional a todo el ancho solo la usa la portada --}}
    {{ $cabecera ?? '' }}

    <div class="px-4 py-12">
        {{ $slot }}
    </div>
</main>
