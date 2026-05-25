<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Orang Tua') — SIAKAD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="h-full antialiased font-sans bg-gray-50">
    <div class="min-h-screen flex flex-col pb-20">
        <header class="sticky top-0 z-20 bg-white border-b border-gray-200 px-4 py-3">
            <div class="flex items-center justify-between">
                <h1 class="text-lg font-headline font-semibold text-gray-900">@yield('title', 'Portal Orang Tua')</h1>
                <div class="flex items-center gap-2">
                    <a href="{{ route('parent.notifikasi') }}" class="relative p-2 text-gray-500 hover:text-gray-700 transition-colors" x-data="{ count: 0 }" x-init="
                        fetch('{{ route('parent.notifikasi.unread') }}').then(r => r.json()).then(d => count = d.count);
                        setInterval(() => { fetch('{{ route('parent.notifikasi.unread') }}').then(r => r.json()).then(d => count = d.count); }, 30000)
                    ">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span x-show="count > 0" x-text="count" class="absolute -top-0.5 -right-0.5 inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 text-[10px] font-bold text-white bg-red-500 rounded-full leading-none"></span>
                    </a>
                    <form method="POST" action="{{ route('parent.logout') }}">
                        @csrf
                        <button type="submit" class="p-2 text-gray-500 hover:text-gray-700 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        @if(session('success'))
            <div class="px-4 pt-3">
                <x-alert type="success">{{ session('success') }}</x-alert>
            </div>
        @endif
        @if(session('error'))
            <div class="px-4 pt-3">
                <x-alert type="error">{{ session('error') }}</x-alert>
            </div>
        @endif

        <main class="flex-1 px-4 py-4">
            @yield('content')
        </main>
    </div>

    <nav class="fixed bottom-0 left-0 right-0 z-20 bg-white border-t border-gray-200 safe-area-bottom">
        <div class="flex items-center justify-around h-16">
            <a href="{{ route('parent.dashboard') }}" class="flex flex-col items-center gap-0.5 px-3 py-1 text-xs font-medium {{ request()->routeIs('parent.dashboard') ? 'text-primary' : 'text-gray-500' }} transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('parent.absensi') }}" class="flex flex-col items-center gap-0.5 px-3 py-1 text-xs font-medium {{ request()->routeIs('parent.absensi') ? 'text-primary' : 'text-gray-500' }} transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                <span>Absensi</span>
            </a>
            <a href="{{ route('parent.nilai') }}" class="flex flex-col items-center gap-0.5 px-3 py-1 text-xs font-medium {{ request()->routeIs('parent.nilai*') ? 'text-primary' : 'text-gray-500' }} transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                <span>Nilai</span>
            </a>
            <a href="{{ route('parent.spp') }}" class="flex flex-col items-center gap-0.5 px-3 py-1 text-xs font-medium {{ request()->routeIs('parent.spp*') ? 'text-primary' : 'text-gray-500' }} transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span>SPP</span>
            </a>
            <a href="{{ route('parent.profil') }}" class="flex flex-col items-center gap-0.5 px-3 py-1 text-xs font-medium {{ request()->routeIs('parent.profil') ? 'text-primary' : 'text-gray-500' }} transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                <span>Profil</span>
            </a>
        </div>
    </nav>
</body>
</html>
