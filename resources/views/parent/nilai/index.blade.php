@extends('layouts.parent')
@section('title', 'Nilai')

@section('content')
<div x-data="{ activeChild: 0 }">
    <div class="flex items-center gap-2 mb-4">
        <form method="GET" class="flex items-center gap-2">
            <select name="semester" onchange="this.form.submit()" class="text-sm border border-gray-300 rounded-radius-md px-3 py-1.5 focus:ring-2 focus:ring-primary focus:border-primary">
                <option value="1" {{ (int)$semester === 1 ? 'selected' : '' }}>Semester 1</option>
                <option value="2" {{ (int)$semester === 2 ? 'selected' : '' }}>Semester 2</option>
            </select>
        </form>
        @if($tahunAktif)
            <span class="text-sm text-gray-500">T.P. {{ $tahunAktif->nama }}</span>
        @endif
    </div>

    @if($children->isEmpty())
        <x-card><p class="text-gray-500 text-center py-8">Belum ada data siswa.</p></x-card>
    @else
        <div class="flex gap-2 overflow-x-auto pb-3 -mx-4 px-4 mb-4">
            @foreach($children as $index => $child)
                <button @click="activeChild = {{ $index }}" :class="activeChild === {{ $index }} ? 'bg-primary text-white shadow-md' : 'bg-white text-gray-600 border border-gray-200'" class="shrink-0 px-4 py-2 rounded-radius-md text-sm font-medium transition-all">
                    {{ $child->nama_lengkap }}
                </button>
            @endforeach
        </div>

        @foreach($children as $index => $child)
            @php $nilaiList = $data[$child->id] ?? collect(); @endphp
            <div x-show="activeChild === {{ $index }}" x-cloak>
                @if($nilaiList->isEmpty())
                    <x-card>
                        <p class="text-gray-500 text-center py-8 text-sm">Belum ada data nilai untuk semester ini.</p>
                    </x-card>
                @else
                    <x-card title="Rekap Nilai — Semester {{ $semester }}">
                        <div class="divide-y divide-gray-100">
                            @foreach($nilaiList as $nilai)
                                <div class="flex items-center justify-between py-3">
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-medium text-gray-800">{{ $nilai->mataPelajaran?->nama ?? '-' }}</p>
                                        @if($nilai->mataPelajaran?->kelompok)
                                            <p class="text-xs text-gray-400">{{ $nilai->mataPelajaran->kelompok }}</p>
                                        @endif
                                    </div>
                                    <div class="text-right ml-3 shrink-0">
                                        <p class="text-sm font-bold {{ ($nilai->tuntas ?? false) ? 'text-green-600' : 'text-red-500' }}">
                                            {{ $nilai->nilai_akhir ?? '-' }}
                                        </p>
                                        @if($nilai->predikat)
                                            <span class="text-[10px] px-2 py-0.5 rounded-pill {{ ($nilai->tuntas ?? false) ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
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
