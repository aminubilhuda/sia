@extends('layouts.admin')

@section('title', 'Detail Penugasan Ekstrakurikuler')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-900 font-headline">Detail Penugasan Ekstrakurikuler</h2>
            <p class="text-sm text-gray-500">Informasi penugasan siswa</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.siswa-ekskul.edit', $siswaEkskul) }}">
                <x-button variant="secondary" size="sm">Edit</x-button>
            </a>
            <a href="{{ route('admin.siswa-ekskul.index') }}">
                <x-button variant="ghost" size="sm">Kembali</x-button>
            </a>
        </div>
    </div>

    <x-card>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Siswa</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswaEkskul->siswa?->nama_lengkap ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Ekstrakurikuler</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswaEkskul->ekstrakurikuler?->nama ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Tahun Pelajaran</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswaEkskul->tahunPelajaran?->nama ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Semester</p>
                <p class="text-sm text-gray-900 mt-1">Semester {{ $siswaEkskul->semester }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Nilai</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswaEkskul->nilai ?? '-' }}</p>
            </div>
            <div class="md:col-span-2">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Deskripsi</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswaEkskul->deskripsi ?? '-' }}</p>
            </div>
        </div>
    </x-card>
</div>
@endsection
