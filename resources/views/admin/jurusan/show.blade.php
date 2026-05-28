@extends('layouts.admin')

@section('title', 'Detail Jurusan')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
            <div>
                <h2 class="text-lg font-semibold text-gray-900 font-headline">Detail Jurusan</h2>
                <p class="text-sm text-gray-500">Informasi lengkap jurusan</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.jurusan.edit', $jurusan) }}">
                    <x-button variant="secondary" size="sm">Edit</x-button>
                </a>
                <a href="{{ route('admin.jurusan.index') }}">
                    <x-button variant="ghost" size="sm">Kembali</x-button>
                </a>
            </div>
        </div>

        <x-card>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Kode</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $jurusan->kode }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $jurusan->nama }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Deskripsi</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $jurusan->deskripsi ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</p>
                    <div class="mt-1">
                        <x-chip variant="{{ $jurusan->is_active ? 'completed' : 'not-started' }}" type="status">{{ $jurusan->is_active ? 'Aktif' : 'Tidak Aktif' }}</x-chip>
                    </div>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Dapodik ID</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $jurusan->dapodik_id ?? '-' }}</p>
                </div>
            </div>
        </x-card>
    </div>
@endsection
