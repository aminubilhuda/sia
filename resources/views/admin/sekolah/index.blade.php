@extends('layouts.admin')

@section('title', 'Data Sekolah')

@section('content')
    <div class="max-w-3xl mx-auto">
        @if ($sekolah)
            <x-card title="Profil Sekolah" subtitle="Informasi lengkap sekolah">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wider">NPSN</p>
                        <p class="text-sm font-medium text-gray-900 mt-1">{{ $sekolah->npsn }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wider">Nama Sekolah</p>
                        <p class="text-sm font-medium text-gray-900 mt-1">{{ $sekolah->nama_sekolah }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wider">Jenjang</p>
                        <p class="text-sm font-medium text-gray-900 mt-1">{{ $sekolah->jenjang }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wider">Akreditasi</p>
                        <p class="text-sm font-medium text-gray-900 mt-1">{{ $sekolah->akreditasi ?? '-' }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-xs text-gray-500 uppercase tracking-wider">Alamat</p>
                        <p class="text-sm font-medium text-gray-900 mt-1">{{ $sekolah->alamat ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wider">Kota</p>
                        <p class="text-sm font-medium text-gray-900 mt-1">{{ $sekolah->kota }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wider">Provinsi</p>
                        <p class="text-sm font-medium text-gray-900 mt-1">{{ $sekolah->provinsi }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wider">Kode Pos</p>
                        <p class="text-sm font-medium text-gray-900 mt-1">{{ $sekolah->kode_pos ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wider">Telepon</p>
                        <p class="text-sm font-medium text-gray-900 mt-1">{{ $sekolah->telepon ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wider">Email</p>
                        <p class="text-sm font-medium text-gray-900 mt-1">{{ $sekolah->email ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wider">Website</p>
                        <p class="text-sm font-medium text-gray-900 mt-1">{{ $sekolah->website ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wider">Kepala Sekolah</p>
                        <p class="text-sm font-medium text-gray-900 mt-1">{{ $sekolah->kepala_sekolah ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wider">NIP Kepala Sekolah</p>
                        <p class="text-sm font-medium text-gray-900 mt-1">{{ $sekolah->nip_kepala ?? '-' }}</p>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex justify-end">
                    <a href="{{ route('admin.sekolah.edit', $sekolah) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-radius-md hover:bg-primary-hover transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                        </svg>
                        Edit Data Sekolah
                    </a>
                </div>
            </x-card>
        @else
            <x-card>
                <div class="text-center py-12">
                    <svg class="w-16 h-16 mx-auto text-gray-300" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z" />
                    </svg>
                    <h3 class="mt-4 text-lg font-semibold text-gray-900 font-headline">Belum Ada Data Sekolah</h3>
                    <p class="mt-1 text-sm text-gray-500">Lengkapi profil sekolah untuk memulai.</p>
                    <div class="mt-6">
                        <a href="{{ route('admin.sekolah.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-radius-md hover:bg-primary-hover transition-colors">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            Buat Data Sekolah
                        </a>
                    </div>
                </div>
            </x-card>
        @endif
    </div>
@endsection
