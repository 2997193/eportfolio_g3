<header class="border-b border-gray-800 bg-[#0d0e11] px-4 py-3 sm:px-6">
    <div class="mx-auto flex w-full max-w-7xl flex-wrap items-center justify-between gap-x-4 gap-y-1">
        <a href="/" class="inline-flex min-h-11 items-center gap-2.5 font-semibold text-white">
            <span class="size-5 rounded-md bg-[#cff245]" aria-hidden="true"></span>
            ePortfolio G3
        </a>

        {{-- en mvil baja a una segunda línea --}}
        <nav class="order-last flex w-full flex-wrap gap-x-6 md:order-none md:w-auto" aria-label="Principal">
            <x-navbar />
        </nav>

        @auth
            <div class="flex items-center gap-3">
                <a href="{{ route('perfil') }}" class="inline-flex min-h-11 items-center gap-2 text-sm font-medium text-white">
                    <span class="inline-flex size-7 items-center justify-center rounded-full bg-[#cff245] text-xs font-semibold text-black" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="sr-only sm:not-sr-only">{{ auth()->user()->name }}</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-xl px-4 py-2 text-sm font-medium border border-gray-700 text-white hover:border-gray-500">Salir</button>
                </form>
            </div>
        @endauth
        @guest
            <div class="flex items-center gap-2">
                <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl px-4 py-2 text-sm font-medium border border-gray-700 text-white hover:border-gray-500">Entrar</a>
                <a href="{{ route('register') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl px-4 py-2 text-sm font-medium bg-[#cff245] text-black hover:brightness-95">Registrarse</a>
            </div>
        @endguest
    </div>
</header>
