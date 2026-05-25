@extends('layouts.admin')

@section('title', 'Detail Orang Tua / Wali')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-900 font-headline">Detail Orang Tua / Wali</h2>
            <p class="text-sm text-gray-500">Informasi lengkap orang tua / wali</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.orang-tua.edit', $orangTua) }}">
                <x-button variant="secondary" size="sm">Edit</x-button>
            </a>
            <a href="{{ route('admin.orang-tua.index') }}">
                <x-button variant="ghost" size="sm">Kembali</x-button>
            </a>
        </div>
    </div>

    <x-card>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama Lengkap</p>
                <p class="text-sm text-gray-900 mt-1">{{ $orangTua->nama_lengkap }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Hubungan</p>
                <p class="text-sm text-gray-900 mt-1">{{ $orangTua->hubungan }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Siswa</p>
                <p class="text-sm text-gray-900 mt-1">{{ $orangTua->siswa?->nama_lengkap ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">NIK</p>
                <p class="text-sm text-gray-900 mt-1">{{ $orangTua->nik ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Tempat Lahir</p>
                <p class="text-sm text-gray-900 mt-1">{{ $orangTua->tempat_lahir ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Tanggal Lahir</p>
                <p class="text-sm text-gray-900 mt-1">{{ $orangTua->tanggal_lahir?->format('d/m/Y') ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pendidikan</p>
                <p class="text-sm text-gray-900 mt-1">{{ $orangTua->pendidikan ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pekerjaan</p>
                <p class="text-sm text-gray-900 mt-1">{{ $orangTua->pekerjaan ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Penghasilan</p>
                <p class="text-sm text-gray-900 mt-1">{{ $orangTua->penghasilan ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Telepon</p>
                <p class="text-sm text-gray-900 mt-1">{{ $orangTua->telepon ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Email</p>
                <p class="text-sm text-gray-900 mt-1">{{ $orangTua->email ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Wali Utama</p>
                <p class="text-sm text-gray-900 mt-1">
                    @if ($orangTua->is_wali_utama)
                        <x-chip variant="completed" type="status">Ya</x-chip>
                    @else
                        <x-chip variant="not-started" type="status">Tidak</x-chip>
                    @endif
                </p>
            </div>
            <div class="md:col-span-2">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Alamat</p>
                <p class="text-sm text-gray-900 mt-1">{{ $orangTua->alamat ?? '-' }}</p>
            </div>
        </div>
    </x-card>
</div>
@endsection
