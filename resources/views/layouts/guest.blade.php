<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <title>@yield('title', 'Login') - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full antialiased font-sans">
    <div class="min-h-screen flex flex-col items-center justify-center px-4">
        <div class="w-full max-w-sm">
            <div class="text-center mb-8">
                <div class="mx-auto w-12 h-12 rounded-radius-md bg-primary flex items-center justify-center text-white font-bold text-xl font-headline mb-4">S</div>
                <h1 class="text-2xl font-bold text-gray-900 font-headline">{{ config('app.name') }}</h1>
                <p class="text-sm text-gray-500 mt-1 font-sans">Sistem Informasi Akademik</p>
            </div>
            @yield('content')
        </div>
    </div>
</body>
</html>
