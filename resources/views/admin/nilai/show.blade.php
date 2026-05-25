@extends('layouts.admin')

@section('title', 'Detail Nilai')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
            <div>
                <h2 class="text-lg font-semibold text-gray-900 font-headline">Detail Nilai</h2>
                <p class="text-sm text-gray-500">Informasi nilai siswa</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.nilai.edit', $nilai) }}">
                    <x-button variant="secondary" size="sm">Edit</x-button>
                </a>
                <a href="{{ route('admin.nilai.index') }}">
                    <x-button variant="ghost" size="sm">Kembali</x-button>
                </a>
            </div>
        </div>

        <x-card>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Siswa</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $nilai->siswa?->nama_lengkap ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Mata Pelajaran</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $nilai->mataPelajaran?->nama ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Kelas</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $nilai->kelas?->nama_kelas ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Tahun Pelajaran</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $nilai->tahunPelajaran?->nama ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Semester</p>
                    <p class="text-sm text-gray-900 mt-1">Semester {{ $nilai->semester }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Komponen</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $nilai->komponen }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Nilai</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $nilai->nilai }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Bobot</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $nilai->bobot ?? '-' }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Keterangan</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $nilai->keterangan ?? '-' }}</p>
                </div>
            </div>
        </x-card>
    </div>
@endsection
