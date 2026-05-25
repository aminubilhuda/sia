@php
$entityLabels = [
    'sekolah' => 'Data Sekolah',
    'peserta_didik' => 'Data Siswa',
    'pengguna' => 'Data Pengguna',
    'kelas' => 'Rombel/Kelas',
    'mata_pelajaran' => 'Mata Pelajaran',
    'anggota_kelas' => 'Anggota Kelas',
    'ekstrakurikuler' => 'Ekstrakurikuler',
    'jadwal' => 'Jadwal Pelajaran',
];
@endphp
@extends('layouts.admin')

@section('title', 'Integrasi Dapodik')

@section('content')
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
    <div>
        <h2 class="text-xl font-semibold text-gray-900 font-headline">Integrasi Dapodik</h2>
        <p class="text-sm text-gray-500 mt-1">Sinkronisasi data dengan API Dapodik Kemdikbudristek.</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.dapodik.settings') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-white text-gray-700 text-sm font-semibold rounded-radius-md border border-gray-300 hover:bg-gray-50 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c-.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
            Pengaturan
        </a>
        @if($configured)
            <form
                action="{{ route('admin.dapodik.sync') }}" method="POST"
                x-data
                @submit.prevent="
                    const btn = $el.querySelector('button');
                    btn.disabled = true;
                    btn.innerHTML = '<svg class=\'inline w-4 h-4 animate-spin\' viewBox=\'0 0 24 24\' fill=\'none\'><circle class=\'opacity-25\' cx=\'12\' cy=\'12\' r=\'10\' stroke=\'currentColor\' stroke-width=\'4\'/><path class=\'opacity-75\' fill=\'currentColor\' d=\'M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z\'/></svg> Sync...';
                    fetch($el.action, { method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=\'csrf-token\']').content }, body: new FormData($el) });
                    window.dispatchEvent(new CustomEvent('sync-all-started'));
                "
            >
                @csrf
                <input type="hidden" name="entity" value="all">
                <x-button type="submit" variant="primary" size="md">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182" /></svg>
                    Sync All
                </x-button>
            </form>
        @endif
    </div>
</div>

@if(!$configured)
    <x-card>
        <div class="text-center py-8">
            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" /></svg>
            <p class="text-gray-500 mb-2">Konfigurasi Dapodik belum lengkap.</p>
            <p class="text-sm text-gray-400 mb-4">Silakan isi API Key dan NPSN di halaman Pengaturan.</p>
            <a href="{{ route('admin.dapodik.settings') }}" class="text-primary hover:underline text-sm font-medium">→ Buka Pengaturan</a>
        </div>
    </x-card>
@else
    <div
        x-data="{
            statuses: {},
            pollTimer: null,
            init() {
                this.fetchStatus();
                this.pollTimer = setInterval(() => this.fetchStatus(), 3000);
                window.addEventListener('sync-all-started', () => {
                    Object.keys(this.statuses).forEach(k => { this.statuses[k].is_running = true; });
                });
            },
            fetchStatus() {
                fetch('{{ route('admin.dapodik.sync-status') }}')
                    .then(r => r.json())
                    .then(data => { this.statuses = data; });
            },
            triggerSync(entity) {
                if (this.statuses[entity]) {
                    this.statuses[entity].is_running = true;
                }
                const fd = new FormData();
                fd.append('_token', '{{ csrf_token() }}');
                fd.append('entity', entity);
                fetch('{{ route('admin.dapodik.sync') }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }, body: fd });
            }
        }"
        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-4 mb-6"
    >
        @foreach($entityLabels as $entity => $label)
            @php $e = $entity; @endphp
            <x-card class="!p-4 !relative">
                <div x-show="statuses['{{ $e }}']?.is_running" class="absolute inset-0 bg-white/70 rounded-radius-md z-10 flex items-center justify-center">
                    <svg class="w-8 h-8 text-primary animate-spin" viewBox="0 0 24 24" fill="none">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/>
                    </svg>
                </div>
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-sm font-semibold text-gray-800">{{ $label }}</h3>
                    @if(in_array($e, $entities))
                        <span
                            x-show="!statuses['{{ $e }}']?.is_running"
                            class="w-2 h-2 rounded-radius-circle"
                            :class="statuses['{{ $e }}']?.last_log?.status === 'success' ? 'bg-green-500' : statuses['{{ $e }}']?.last_log ? 'bg-red-500' : 'bg-gray-300'"
                        ></span>
                        <span
                            x-show="statuses['{{ $e }}']?.is_running"
                            class="w-2 h-2 rounded-radius-circle bg-blue-500 animate-pulse"
                        ></span>
                    @else
                        <span class="text-xs text-gray-400">Nonaktif</span>
                    @endif
                </div>
                @if(in_array($e, $entities))
                    <div x-show="!statuses['{{ $e }}']?.is_running">
                        <template x-if="statuses['{{ $e }}']?.last_log">
                            <div>
                                <p
                                    class="text-xs"
                                    :class="statuses['{{ $e }}'].last_log.status === 'success' ? 'text-green-600' : (statuses['{{ $e }}'].last_log.status === 'partial' ? 'text-yellow-600' : 'text-red-600')"
                                    x-text="statuses['{{ $e }}'].last_log.status === 'success' ? '✓ Sukses' : (statuses['{{ $e }}'].last_log.status === 'partial' ? '⚠ Sebagian' : '✗ Gagal')"
                                ></p>
                                <p class="text-xs text-gray-400 mt-0.5" x-text="statuses['{{ $e }}'].last_log.diff"></p>
                                <p class="text-xs text-gray-500 mt-0.5" x-text="statuses['{{ $e }}'].last_log.message"></p>
                            </div>
                        </template>
                        <template x-if="!statuses['{{ $e }}']?.last_log">
                            <p class="text-xs text-gray-400">Belum pernah sync</p>
                        </template>
                    </div>
                    <div x-show="statuses['{{ $e }}']?.is_running" class="text-xs text-blue-600 mt-1">
                        <svg class="inline w-3 h-3 animate-spin mr-1" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/>
                        </svg>
                        Menyinkronkan...
                    </div>
                    <div class="mt-2">
                        <button
                            @click="triggerSync('{{ $e }}')"
                            :disabled="statuses['{{ $e }}']?.is_running"
                            class="text-xs"
                            :class="statuses['{{ $e }}']?.is_running ? 'text-gray-300 cursor-not-allowed' : 'text-primary hover:underline'"
                            x-text="statuses['{{ $e }}']?.is_running ? 'Menyinkronkan...' : 'Sync Sekarang'"
                        >Sync Sekarang</button>
                    </div>
                @endif
            </x-card>
        @endforeach
    </div>

    <x-card title="Ringkasan">
        <div class="space-y-2 text-sm">
            <div class="flex justify-between"><span class="text-gray-500">Entity aktif</span><span class="font-medium">{{ count($entities) }} entity</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Base URL</span><span class="font-medium text-xs font-mono">{{ $baseUrl }}</span></div>
            <div class="flex justify-between"><span class="text-gray-500">NPSN</span><span class="font-medium">{{ $npsn }}</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Timeout / Retry</span><span class="font-medium">{{ $timeout }}s / {{ $retry }}x</span></div>
        </div>
    </x-card>
@endif
@endsection