<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Título dinámico desde Inertia --}}
    <title inertia>{{ config('app.name', 'Shiloh') }}</title>

    {{-- Favicon opcional --}}
    <link rel="icon" type="image/png" href="/favicon.ico">

    {{-- Vite --}}
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])

    {{-- Head dinámico de Inertia --}}
    @inertiaHead
</head>

<body class="bg-gray-50 text-gray-900 antialiased">
    @inertia
</body>
</html>