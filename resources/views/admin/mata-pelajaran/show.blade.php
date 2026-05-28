@extends('layouts.admin')

@section('title', 'Detail Mata Pelajaran')

@section('content')
    <div class="max-w-2xl mx-auto">
        <x-card title="Detail Mata Pelajaran">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Kode</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $mataPelajaran->kode }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Nama</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $mataPelajaran->nama }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Kelompok</p>
                    <div class="mt-1">
                        <x-chip variant="default" type="filter">{{ $mataPelajaran->kelompok }}</x-chip>
                    </div>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Tingkat</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">Kelas {{ $mataPelajaran->tingkat }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Jurusan</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $mataPelajaran->jurusan?->nama ?? 'Semua' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Kurikulum</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $mataPelajaran->kurikulum?->nama ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Jam per Minggu</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $mataPelajaran->jam_per_minggu }} JP</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">KKM</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $mataPelajaran->kkm ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Status</p>
                    <div class="mt-1">
                        <x-chip variant="{{ $mataPelajaran->is_active ? 'completed' : 'not-started' }}" type="status">{{ $mataPelajaran->is_active ? 'Aktif' : 'Tidak Aktif' }}</x-chip>
                    </div>
                </div>
            </div>

            @if ($mataPelajaran->capaian_pembelajaran)
                <div class="mt-6 pt-4 border-t border-gray-100">
                    <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Capaian Pembelajaran</p>
                    <p class="text-sm text-gray-700">{{ $mataPelajaran->capaian_pembelajaran }}</p>
                </div>
            @endif

            <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between">
                <a href="{{ route('admin.mata-pelajaran.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Kembali</a>
                <a href="{{ route('admin.mata-pelajaran.edit', $mataPelajaran) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-radius-md hover:bg-primary-hover transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                    Edit
                </a>
            </div>
        </x-card>
    </div>
@endsection
