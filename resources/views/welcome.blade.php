<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <title>{{ config('app.name') }} - Sistem Informasi Akademik</title>
    @vite(['resources/css/app.css'])
</head>
<body class="h-full antialiased font-sans bg-gradient-to-br from-orange-50 via-white to-orange-50">
    <div class="min-h-screen flex flex-col">
        <nav class="flex items-center justify-between px-4 sm:px-6 py-4 max-w-7xl mx-auto w-full">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-radius-md bg-primary flex items-center justify-center text-white font-bold text-sm font-headline">S</div>
                <span class="font-headline font-semibold text-gray-900 text-base sm:text-lg">{{ config('app.name') }}</span>
            </div>
            <div class="flex items-center gap-4">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-primary hover:text-primary-hover whitespace-nowrap">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-primary hover:text-primary-hover whitespace-nowrap">Masuk</a>
                @endauth
            </div>
        </nav>

        <main class="flex-1 flex items-center justify-center px-4 sm:px-6">
            <div class="text-center max-w-2xl w-full">
                <div class="mx-auto w-14 sm:w-16 h-14 sm:h-16 rounded-radius-md bg-primary flex items-center justify-center text-white font-bold text-xl sm:text-2xl mb-6 sm:mb-8 shadow-lg shadow-orange-200 font-headline">S</div>
                <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-3 sm:mb-4 tracking-tight font-headline">{{ config('app.name') }}</h1>
                <p class="text-base sm:text-lg text-gray-500 mb-2">Sistem Informasi Akademik</p>
                <p class="text-sm sm:text-base text-gray-400 mb-6 sm:mb-8 max-w-md mx-auto px-2">Platform manajemen sekolah terintegrasi untuk data siswa, absensi, penilaian, SPP, dan penggajian.</p>
                @guest
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-radius-md bg-primary px-5 sm:px-6 py-2.5 sm:py-3 text-sm font-semibold text-white hover:bg-primary-hover shadow-sm transition-colors">
                        Masuk ke Aplikasi
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                @endguest
            </div>
        </main>

        <footer class="py-6 text-center text-xs text-gray-400">
            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
        </footer>
    </div>
</body>
</html>
