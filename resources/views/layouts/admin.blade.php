<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <title>@yield('title', config('app.name')) - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://unpkg.com/tabulator-tables@6.3.1/dist/css/tabulator_simple.min.css" rel="stylesheet">
    <script type="text/javascript" src="https://unpkg.com/tabulator-tables@6.3.1/dist/js/tabulator.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        .tabulator { border: none !important; border-radius: 12px !important; overflow: hidden !important; }
        .tabulator-header { background: #f9fafb !important; border-bottom: 2px solid #e5e7eb !important; }
        .tabulator-header .tabulator-col { background: #f9fafb !important; border-right: 1px solid #e5e7eb !important; }
        .tabulator-header .tabulator-col-title { color: #374151 !important; font-weight: 600 !important; font-size: 0.875rem !important; }
        .tabulator-row { border-bottom: 1px solid #f3f4f6 !important; }
        .tabulator-row:nth-child(even) { background: #f9fafb !important; }
        .tabulator-row:hover { background: #f3f4f6 !important; }
        .tabulator-cell { color: #4b5563 !important; font-size: 0.875rem !important; padding: 0.75rem 1rem !important; }
        .tabulator-footer { background: #ffffff !important; border-top: 1px solid #e5e7eb !important; }
        .tabulator-footer .tabulator-page { background: #ffffff !important; color: #374151 !important; border: 1px solid #d1d5db !important; border-radius: 6px !important; padding: 0.375rem 0.75rem !important; font-size: 0.875rem !important; }
        .tabulator-footer .tabulator-page.active { background: #f97316 !important; color: #ffffff !important; border-color: #f97316 !important; }
        .tabulator-footer .tabulator-page:hover:not(.active):not(:disabled) { background: #f3f4f6 !important; }
        .tabulator-footer .tabulator-page-size { background: #ffffff !important; color: #374151 !important; border: 1px solid #d1d5db !important; border-radius: 6px !important; padding: 0.25rem 0.5rem !important; }
        .tabulator-loader { background: rgba(255,255,255,0.8) !important; }
        .tabulator-loader .tabulator-loader-msg { font-size: 0.875rem !important; }
        @media (max-width: 1024px) {
            .tabulator-footer { flex-wrap: wrap !important; gap: 0.5rem !important; }
            .tabulator-footer .tabulator-paginator { width: 100% !important; display: flex !important; justify-content: center !important; }
        }
    </style>
</head>
<body class="h-full antialiased font-sans">
    <div class="min-h-screen flex" x-data="{ sidebarOpen: false }">
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-20 bg-black/50 lg:hidden" x-transition.opacity></div>

        <aside class="fixed inset-y-0 left-0 z-30 w-64 bg-white border-r border-gray-200 flex flex-col transform transition-transform duration-200 ease-in-out -translate-x-full lg:!translate-x-0"
               :class="sidebarOpen ? 'translate-x-0' : ''">
            <div class="h-16 flex items-center justify-between px-4 border-b border-gray-200">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-radius-md bg-primary flex items-center justify-center text-white font-bold text-sm font-headline">S</div>
                    <span class="font-headline font-semibold text-gray-900 text-lg">{{ config('app.name') }}</span>
                </div>
                <button @click="sidebarOpen = false" class="text-gray-400 hover:text-gray-600 lg:hidden">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1"
                 x-init="$nextTick(() => { $el.querySelector('.text-primary.bg-primary-light')?.scrollIntoView({ block: 'center', behavior: 'auto' }) })">
                <x-nav-item href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')">Dashboard</x-nav-item>
                <div class="pt-4">
                    <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Master Data</p>
                    <div class="mt-2 space-y-1">
                        <x-nav-item href="{{ route('admin.sekolah.index') }}" :active="request()->routeIs('admin.sekolah.*')">Sekolah</x-nav-item>
                        <x-nav-item href="{{ route('admin.tahun-pelajaran.index') }}" :active="request()->routeIs('admin.tahun-pelajaran.*')">Tahun Pelajaran</x-nav-item>
                        <x-nav-item href="{{ route('admin.kurikulum.index') }}" :active="request()->routeIs('admin.kurikulum.*')">Kurikulum</x-nav-item>
                        <x-nav-item href="{{ route('admin.jurusan.index') }}" :active="request()->routeIs('admin.jurusan.*')">Jurusan</x-nav-item>
                        <x-nav-item href="{{ route('admin.kelas.index') }}" :active="request()->routeIs('admin.kelas.*')">Kelas</x-nav-item>
                        <x-nav-item href="{{ route('admin.mata-pelajaran.index') }}" :active="request()->routeIs('admin.mata-pelajaran.*')">Mata Pelajaran</x-nav-item>
                        <x-nav-item href="{{ route('admin.jadwal-pelajaran.index') }}" :active="request()->routeIs('admin.jadwal-pelajaran.*')">Jadwal Pelajaran</x-nav-item>
                    </div>
                </div>
                <div class="pt-4">
                    <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Data</p>
                    <div class="mt-2 space-y-1">
                        <x-nav-item href="{{ route('admin.siswa.index') }}" :active="request()->routeIs('admin.siswa.*')">Siswa</x-nav-item>
                        <x-nav-item href="{{ route('admin.orang-tua.index') }}" :active="request()->routeIs('admin.orang-tua.*')">Orang Tua</x-nav-item>
                        <x-nav-item href="{{ route('admin.pegawai.index') }}" :active="request()->routeIs('admin.pegawai.*')">Guru & Pegawai</x-nav-item>
                        <x-nav-item href="{{ route('admin.ekstrakurikuler.index') }}" :active="request()->routeIs('admin.ekstrakurikuler.*')">Ekstrakurikuler</x-nav-item>
                        <x-nav-item href="{{ route('admin.siswa-ekskul.index') }}" :active="request()->routeIs('admin.siswa-ekskul.*')">Siswa Ekskul</x-nav-item>
                        <x-nav-item href="{{ route('admin.siswa-kelas.index') }}" :active="request()->routeIs('admin.siswa-kelas.*')">Anggota Kelas</x-nav-item>
                    </div>
                </div>
                <div class="pt-4">
                    <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Monitoring</p>
                    <div class="mt-2 space-y-1">
                        <x-nav-item href="{{ route('admin.absensi-siswa.index') }}" :active="request()->routeIs('admin.absensi-siswa.*')">Absensi Siswa</x-nav-item>
                        <x-nav-item href="{{ route('admin.absensi-pegawai.index') }}" :active="request()->routeIs('admin.absensi-pegawai.*')">Absensi Pegawai</x-nav-item>
                        <x-nav-item href="{{ route('admin.nilai.index') }}" :active="request()->routeIs('admin.nilai.*')">Nilai</x-nav-item>
                        <x-nav-item href="{{ route('admin.rekap-nilai.index') }}" :active="request()->routeIs('admin.rekap-nilai.*')">Rekap Nilai</x-nav-item>
                        <x-nav-item href="{{ route('admin.template-rapor.index') }}" :active="request()->routeIs('admin.template-rapor.*')">Template Rapor</x-nav-item>
                        <x-nav-item href="{{ route('admin.rapor.index') }}" :active="request()->routeIs('admin.rapor.*')">Rapor</x-nav-item>
                    </div>
                </div>
                <div class="pt-4">
                    <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Keuangan</p>
                    <div class="mt-2 space-y-1">
                        <x-nav-item href="{{ route('admin.tarif-spp.index') }}" :active="request()->routeIs('admin.tarif-spp.*')">Tarif SPP</x-nav-item>
                        <x-nav-item href="{{ route('admin.tagihan-spp.index') }}" :active="request()->routeIs('admin.tagihan-spp.*')">Tagihan SPP</x-nav-item>
                        <x-nav-item href="{{ route('admin.pembayaran-spp.index') }}" :active="request()->routeIs('admin.pembayaran-spp.*')">Pembayaran SPP</x-nav-item>
                        <x-nav-item href="{{ route('admin.komponen-gaji.index') }}" :active="request()->routeIs('admin.komponen-gaji.*')">Komponen Gaji</x-nav-item>
                        <x-nav-item href="{{ route('admin.gaji-pegawai.index') }}" :active="request()->routeIs('admin.gaji-pegawai.*')">Gaji Pegawai</x-nav-item>
                        <x-nav-item href="{{ route('admin.detail-gaji.index') }}" :active="request()->routeIs('admin.detail-gaji.*')">Detail Gaji</x-nav-item>
                    </div>
                </div>
                <div class="pt-4">
                    <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Sistem</p>
                    <div class="mt-2 space-y-1">
                        <x-nav-item href="{{ route('admin.users.index') }}" :active="request()->routeIs('admin.users.*')">Pengguna</x-nav-item>
                        <x-nav-item href="#">Pengaturan</x-nav-item>
                        <x-nav-item href="{{ route('admin.dapodik.index') }}" :active="request()->routeIs('admin.dapodik.*')">Dapodik</x-nav-item>
                        <x-nav-item href="#">Laporan</x-nav-item>
                    </div>
                </div>
            </nav>
            <div class="border-t border-gray-200 p-4">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-radius-circle bg-primary-light flex items-center justify-center text-primary font-semibold text-sm font-headline">
                        {{ substr(auth()->user()?->name ?? 'U', 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">{{ auth()->user()?->name ?? 'Guest' }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ auth()->user()?->getRoleNames()->first() ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <main class="flex-1 min-w-0 lg:ml-64">
            <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-4 lg:px-8 sticky top-0 z-10">
                <div class="flex items-center gap-3 min-w-0">
                    <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-radius-sm">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                    <h1 class="text-lg font-semibold text-gray-900 font-headline truncate">@yield('title', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-3 lg:gap-4 flex-shrink-0"
                     x-data="{ open: false, unread: {{ auth()->user()?->unreadNotifications->count() ?? 0 }} }"
                     @notification-received.window="unread++">
                    <div class="relative">
                        <button @click="open = !open" class="relative p-2 text-gray-400 hover:text-gray-600 rounded-radius-sm hover:bg-gray-100">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                            </svg>
                            <span x-show="unread > 0" x-text="unread" class="absolute -top-0.5 -right-0.5 w-4.5 h-4.5 bg-red-500 text-white text-[10px] font-bold rounded-radius-circle flex items-center justify-center"></span>
                        </button>
                        <div x-show="open" @click.outside="open = false" x-cloak
                             class="absolute right-0 mt-2 w-80 bg-white rounded-radius-md shadow-xl border border-gray-200 z-50">
                            <div class="px-4 py-3 border-b border-gray-100">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-semibold text-gray-900">Notifikasi</p>
                                    <span x-show="unread > 0" x-text="unread + ' baru'" class="text-xs text-primary"></span>
                                </div>
                            </div>
                            <div class="max-h-80 overflow-y-auto">
                                @forelse(auth()->user()?->unreadNotifications->take(10) ?? [] as $notification)
                                    <a href="{{ $notification->data['url'] ?? '#' }}" @click="open = false; unread = Math.max(0, unread - 1); $wire ?? markAsRead('{{ $notification->id }}')"
                                       class="flex items-start gap-3 px-4 py-3 hover:bg-gray-50 border-b border-gray-50 last:border-0">
                                        <div class="flex-shrink-0 mt-0.5">
                                            @php $icon = $notification->data['icon'] ?? 'bell'; @endphp
                                            <svg class="w-4 h-4 {{ $notification->data['status'] === 'success' ? 'text-green-500' : ($notification->data['status'] === 'partial' ? 'text-yellow-500' : 'text-red-500') }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                @if($icon === 'check-circle')
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                @elseif($icon === 'exclamation-triangle')
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                                                @else
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                @endif
                                            </svg>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs font-medium text-gray-900">{{ $notification->data['title'] ?? '' }}</p>
                                            <p class="text-xs text-gray-500 truncate">{{ $notification->data['message'] ?? '' }}</p>
                                            <p class="text-[10px] text-gray-400 mt-0.5">{{ $notification->created_at->diffForHumans() }}</p>
                                        </div>
                                    </a>
                                @empty
                                    <p class="text-sm text-gray-400 text-center py-6">Tidak ada notifikasi</p>
                                @endforelse
                            </div>
                            <div class="border-t border-gray-100 px-4 py-2">
                                <form method="POST" action="{{ route('admin.notifications.read-all') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-xs text-primary hover:underline">Tandai semua sudah dibaca</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-gray-500 hover:text-gray-700 whitespace-nowrap">Logout</button>
                    </form>
                </div>
            </header>

            <div class="p-4 lg:p-8">
                @if (session('success'))
                    <x-alert type="success" :message="session('success')" />
                @endif
                @if (session('error'))
                    <x-alert type="error" :message="session('error')" />
                @endif
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
