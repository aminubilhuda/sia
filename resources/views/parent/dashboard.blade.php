@extends('layouts.parent')
@section('title', 'Dashboard')

@section('content')
<div x-data="{ activeChild: 0 }">
    @if($children->isEmpty())
        <x-card>
            <p class="text-gray-500 text-center py-8">Belum ada data siswa yang terhubung dengan akun ini.</p>
        </x-card>
    @else
        <div class="flex gap-2 overflow-x-auto pb-3 -mx-4 px-4 mb-2" x-ref="childTabs">
            @foreach($children as $index => $child)
                <button @click="activeChild = {{ $index }}" :class="activeChild === {{ $index }} ? 'bg-primary text-white shadow-md' : 'bg-white text-gray-600 border border-gray-200'" class="shrink-0 px-4 py-2 rounded-radius-md text-sm font-medium transition-all">
                    {{ $child->nama_lengkap }}
                </button>
            @endforeach
        </div>

        @foreach($children as $index => $child)
            <div x-show="activeChild === {{ $index }}" x-cloak>
                @php $d = $data[$child->id] ?? []; @endphp

                <div class="grid grid-cols-2 gap-3 mb-4">
                    <x-card class="!p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-radius-circle bg-green-100 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs text-gray-500">Kehadiran Hari Ini</p>
                                <p class="text-sm font-semibold text-gray-800 truncate">{{ $d['absensi_hari_ini']?->status ?? 'Belum tercatat' }}</p>
                            </div>
                        </div>
                    </x-card>

                    <x-card class="!p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-radius-circle bg-blue-100 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs text-gray-500">Nilai Terbaru</p>
                                <p class="text-sm font-semibold text-gray-800 truncate">{{ $d['nilai_terbaru']->count() > 0 ? $d['nilai_terbaru']->count().' mapel' : 'Belum ada' }}</p>
                            </div>
                        </div>
                    </x-card>

                    <x-card class="!p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-radius-circle bg-yellow-100 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs text-gray-500">Tagihan SPP</p>
                                <p class="text-sm font-semibold text-gray-800 truncate">{{ $d['tagihan_belum_bayar'] > 0 ? $d['tagihan_belum_bayar'].' belum bayar' : 'Lunas' }}</p>
                            </div>
                        </div>
                    </x-card>

                    <x-card class="!p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-radius-circle bg-purple-100 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs text-gray-500">Rapor Terbaru</p>
                                <p class="text-sm font-semibold text-gray-800 truncate">{{ $d['rapor_terbaru'] ? 'Semester '.$d['rapor_terbaru']->semester.' ('.$d['rapor_terbaru']->tahunPelajaran?->nama.')' : 'Belum ada' }}</p>
                            </div>
                        </div>
                    </x-card>
                </div>

                @if($d['nilai_terbaru']->count() > 0)
                    <x-card title="Nilai Terbaru">
                        <div class="divide-y divide-gray-100">
                            @foreach($d['nilai_terbaru'] as $nilai)
                                <div class="flex items-center justify-between py-2">
                                    <span class="text-sm text-gray-700">{{ $nilai->mataPelajaran?->nama ?? '-' }}</span>
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-semibold {{ ($nilai->tuntas ?? false) ? 'text-green-600' : 'text-red-500' }}">
                                            {{ $nilai->nilai_akhir ?? '-' }}
                                        </span>
                                        @if($nilai->predikat)
                                            <span class="text-xs px-2 py-0.5 rounded-pill {{ $nilai->tuntas ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                                {{ $nilai->predikat }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </x-card>
                @endif
            </div>
        @endforeach
    @endif
</div>
@endsection
