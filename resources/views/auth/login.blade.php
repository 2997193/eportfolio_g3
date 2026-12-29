<x-layout titulo="Entrar" ancho="max-w-md">
    <h1 class="text-3xl font-bold">Entrar</h1>

    <x-auth-session-status :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-5 rounded-3xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        @csrf

        <div>
            <label for="email" class="mb-1 block text-sm font-medium">Correo</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 focus:border-gray-900 focus:outline-none focus:ring-2 focus:ring-[#cff245]">
            @error('email')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-1 block text-sm font-medium">Contraseña</label>
            <input id="password" name="password" type="password" required autocomplete="current-password" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 focus:border-gray-900 focus:outline-none focus:ring-2 focus:ring-[#cff245]">
            @error('password')
                <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="remember" class="rounded border-gray-300 text-gray-900 focus:ring-gray-500">
            Recuérdame
        </label>

        <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-xl px-4 py-2 text-sm font-medium bg-[#cff245] text-black hover:brightness-95">Entrar</button>
    </form>

    <p class="text-sm text-gray-600">
        ¿No tienes cuenta? <a href="{{ route('register') }}" class="self-start text-sm font-medium text-gray-900 underline underline-offset-4">Regístrate</a>.
        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="self-start text-sm font-medium text-gray-900 underline underline-offset-4">He olvidado la contraseña</a>
        @endif
    </p>
</x-layout>
