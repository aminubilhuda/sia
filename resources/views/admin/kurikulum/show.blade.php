@extends('layouts.admin')

@section('title', 'Detail Kurikulum')

@section('content')
    <div class="max-w-2xl mx-auto">
        <x-card title="Detail Kurikulum">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Kode</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $kurikulum->kode }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Nama</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $kurikulum->nama }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Tipe Penilaian</p>
                    <div class="mt-1">
                        <x-chip variant="{{ $kurikulum->tipe_penilaian == 'KKM' ? 'completed' : 'in-progress' }}" type="status">{{ $kurikulum->tipe_penilaian }}</x-chip>
                    </div>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Tipe Rapor</p>
                    <div class="mt-1">
                        <x-chip variant="default" type="filter">{{ $kurikulum->tipe_rapor }}</x-chip>
                    </div>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Status</p>
                    <div class="mt-1">
                        <x-chip variant="{{ $kurikulum->is_active ? 'completed' : 'not-started' }}" type="status">{{ $kurikulum->is_active ? 'Aktif' : 'Tidak Aktif' }}</x-chip>
                    </div>
                </div>
            </div>

            @if ($kurikulum->deskripsi)
                <div class="mt-6 pt-4 border-t border-gray-100">
                    <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Deskripsi</p>
                    <p class="text-sm text-gray-700">{{ $kurikulum->deskripsi }}</p>
                </div>
            @endif

            @if ($kurikulum->komponen_nilai)
                <div class="mt-6 pt-4 border-t border-gray-100">
                    <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Komponen Nilai</p>
                    <div class="bg-gray-50 rounded-radius-sm p-4">
                        @php $komponen = is_string($kurikulum->komponen_nilai) ? json_decode($kurikulum->komponen_nilai, true) : $kurikulum->komponen_nilai; @endphp
                        @if ($komponen)
                            <pre class="text-xs font-mono text-gray-700 whitespace-pre-wrap">{{ json_encode($komponen, JSON_PRETTY_PRINT) }}</pre>
                        @else
                            <p class="text-sm text-gray-500">Tidak ada data.</p>
                        @endif
                    </div>
                </div>
            @endif

            @if ($kurikulum->bobot_nilai)
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Bobot Nilai</p>
                    <div class="bg-gray-50 rounded-radius-sm p-4">
                        @php $bobot = is_string($kurikulum->bobot_nilai) ? json_decode($kurikulum->bobot_nilai, true) : $kurikulum->bobot_nilai; @endphp
                        @if ($bobot)
                            <pre class="text-xs font-mono text-gray-700 whitespace-pre-wrap">{{ json_encode($bobot, JSON_PRETTY_PRINT) }}</pre>
                        @else
                            <p class="text-sm text-gray-500">Tidak ada data.</p>
                        @endif
                    </div>
                </div>
            @endif

            <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between">
                <a href="{{ route('admin.kurikulum.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Kembali</a>
                <a href="{{ route('admin.kurikulum.edit', $kurikulum) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-radius-md hover:bg-primary-hover transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                    Edit
                </a>
            </div>
        </x-card>
    </div>
@endsection
