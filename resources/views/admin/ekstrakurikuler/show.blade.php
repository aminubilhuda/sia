@extends('layouts.admin')

@section('title', 'Detail Ekstrakurikuler')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-900 font-headline">Detail Ekstrakurikuler</h2>
            <p class="text-sm text-gray-500">Informasi lengkap ekstrakurikuler</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.ekstrakurikuler.edit', $ekstrakurikuler) }}">
                <x-button variant="secondary" size="sm">Edit</x-button>
            </a>
            <a href="{{ route('admin.ekstrakurikuler.index') }}">
                <x-button variant="ghost" size="sm">Kembali</x-button>
            </a>
        </div>
    </div>

    <x-card>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama Ekstrakurikuler</p>
                <p class="text-sm text-gray-900 mt-1">{{ $ekstrakurikuler->nama }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pembina</p>
                <p class="text-sm text-gray-900 mt-1">{{ $ekstrakurikuler->pembina?->nama_lengkap ?? '-' }}</p>
            </div>
            <div class="md:col-span-2">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Deskripsi</p>
                <p class="text-sm text-gray-900 mt-1">{{ $ekstrakurikuler->deskripsi ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Hari</p>
                <p class="text-sm text-gray-900 mt-1">{{ $ekstrakurikuler->hari }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Jam</p>
                <p class="text-sm text-gray-900 mt-1">
                    {{ $ekstrakurikuler->jam_mulai ? \Carbon\Carbon::parse($ekstrakurikuler->jam_mulai)->format('H:i') : '-' }}
                    -
                    {{ $ekstrakurikuler->jam_selesai ? \Carbon\Carbon::parse($ekstrakurikuler->jam_selesai)->format('H:i') : '-' }}
                </p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Tempat</p>
                <p class="text-sm text-gray-900 mt-1">{{ $ekstrakurikuler->tempat ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Kuota</p>
                <p class="text-sm text-gray-900 mt-1">{{ $ekstrakurikuler->kuota }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</p>
                <p class="text-sm text-gray-900 mt-1">
                    <x-chip variant="{{ $ekstrakurikuler->is_active ? 'completed' : 'not-started' }}" type="status">{{ $ekstrakurikuler->is_active ? 'Aktif' : 'Tidak Aktif' }}</x-chip>
                </p>
            </div>
        </div>
    </x-card>
</div>
@endsection
