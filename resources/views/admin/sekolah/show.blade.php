@extends('layouts.admin')

@section('title', 'Detail Sekolah')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-900 font-headline">Detail Sekolah</h2>
            <p class="text-sm text-gray-500">Informasi profil sekolah</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.sekolah.edit', $sekolah) }}">
                <x-button variant="secondary" size="sm">Edit</x-button>
            </a>
            <a href="{{ route('admin.sekolah.index') }}">
                <x-button variant="ghost" size="sm">Kembali</x-button>
            </a>
        </div>
    </div>

    <x-card>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">NPSN</p>
                <p class="text-sm text-gray-900 mt-1">{{ $sekolah->npsn ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama Sekolah</p>
                <p class="text-sm text-gray-900 mt-1">{{ $sekolah->nama_sekolah }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Jenjang</p>
                <p class="text-sm text-gray-900 mt-1">{{ $sekolah->jenjang ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Akreditasi</p>
                <p class="text-sm text-gray-900 mt-1">{{ $sekolah->akreditasi ?? '-' }}</p>
            </div>
            <div class="md:col-span-2">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Alamat</p>
                <p class="text-sm text-gray-900 mt-1">{{ $sekolah->alamat ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Kota</p>
                <p class="text-sm text-gray-900 mt-1">{{ $sekolah->kota ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Provinsi</p>
                <p class="text-sm text-gray-900 mt-1">{{ $sekolah->provinsi ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Kode Pos</p>
                <p class="text-sm text-gray-900 mt-1">{{ $sekolah->kode_pos ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Telepon</p>
                <p class="text-sm text-gray-900 mt-1">{{ $sekolah->telepon ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Email</p>
                <p class="text-sm text-gray-900 mt-1">{{ $sekolah->email ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Website</p>
                <p class="text-sm text-gray-900 mt-1">{{ $sekolah->website ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Kepala Sekolah</p>
                <p class="text-sm text-gray-900 mt-1">{{ $sekolah->kepala_sekolah ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">NIP Kepala Sekolah</p>
                <p class="text-sm text-gray-900 mt-1">{{ $sekolah->nip_kepala ?? '-' }}</p>
            </div>
        </div>
    </x-card>
</div>
@endsection
