<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Acesso ao Sistema — {{ config('app.name', 'SINAL') }}</title>
    <meta name="theme-color" content="#0B0F19">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-sinal.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/logo-sinal.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-sinal.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans antialiased bg-[#0B0F19] text-[#F1F5F9] industrial-grid-bg flex items-center justify-center min-h-screen p-4">
    {{ $slot }}
    @livewireScripts
</body>
</html>
