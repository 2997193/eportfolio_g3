@props(['titulo' => null])

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $titulo ?? 'ePortfolio' }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('sendit/imgs/favico.png') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-[#f6f7fa] font-sans text-gray-900 antialiased">
    <x-sendit.header />
    <x-sendit.main>
        <x-slot:cabecera>{{ $cabecera ?? '' }}</x-slot:cabecera>
        {{ $slot }}
    </x-sendit.main>
    <x-sendit.footer />
</body>
</html>
