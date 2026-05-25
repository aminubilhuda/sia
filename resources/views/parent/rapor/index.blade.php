@extends('layouts.parent')
@section('title', 'Rapor')

@section('content')
<div x-data="{ activeChild: 0 }">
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
            @php $raporList = $data[$child->id] ?? collect(); @endphp
            <div x-show="activeChild === {{ $index }}" x-cloak>
                @if($raporList->isEmpty())
                    <x-card>
                        <p class="text-gray-500 text-center py-8 text-sm">Belum ada rapor yang diterbitkan.</p>
                    </x-card>
                @else
                    <div class="space-y-3">
                        @foreach($raporList as $rapor)
                            <x-card>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">Semester {{ $rapor->semester }}</p>
                                        <p class="text-xs text-gray-500">{{ $rapor->tahunPelajaran?->nama }} — {{ $rapor->templateRapor?->tipe === 'B' ? 'Kur. Merdeka' : 'K-13' }}</p>
                                        @if($rapor->diterbitkan_at)
                                            <p class="text-xs text-gray-400 mt-0.5">Diterbitkan: {{ $rapor->diterbitkan_at->isoFormat('DD MMM YYYY') }}</p>
                                        @endif
                                    </div>
                                    <a href="{{ route('parent.rapor.download', $rapor) }}" class="inline-flex items-center gap-1.5 px-3 py-2 bg-primary text-white text-sm font-medium rounded-radius-md hover:bg-primary/90 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                        <span class="text-xs">PDF</span>
                                    </a>
                                </div>
                            </x-card>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    @endif
</div>
@endsection
