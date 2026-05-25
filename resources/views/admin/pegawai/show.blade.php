@extends('layouts.admin')

@section('title', 'Detail Pegawai')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-900 font-headline">Detail Pegawai</h2>
            <p class="text-sm text-gray-500">Informasi lengkap pegawai</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.pegawai.edit', $pegawai) }}">
                <x-button variant="secondary" size="sm">Edit</x-button>
            </a>
            <a href="{{ route('admin.pegawai.index') }}">
                <x-button variant="ghost" size="sm">Kembali</x-button>
            </a>
        </div>
    </div>

    <x-card>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">NIP</p>
                <p class="text-sm text-gray-900 mt-1">{{ $pegawai->nip ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">NUPTK</p>
                <p class="text-sm text-gray-900 mt-1">{{ $pegawai->nuptk ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">NIK</p>
                <p class="text-sm text-gray-900 mt-1">{{ $pegawai->nik ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama Lengkap</p>
                <p class="text-sm text-gray-900 mt-1">{{ $pegawai->nama_lengkap }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Jenis Kelamin</p>
                <p class="text-sm text-gray-900 mt-1">{{ $pegawai->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Agama</p>
                <p class="text-sm text-gray-900 mt-1">{{ $pegawai->agama ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Tempat Lahir</p>
                <p class="text-sm text-gray-900 mt-1">{{ $pegawai->tempat_lahir ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Tanggal Lahir</p>
                <p class="text-sm text-gray-900 mt-1">{{ $pegawai->tanggal_lahir?->format('d/m/Y') ?? '-' }}</p>
            </div>
            <div class="md:col-span-2">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Alamat</p>
                <p class="text-sm text-gray-900 mt-1">{{ $pegawai->alamat ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Telepon</p>
                <p class="text-sm text-gray-900 mt-1">{{ $pegawai->telepon ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Email</p>
                <p class="text-sm text-gray-900 mt-1">{{ $pegawai->email ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Jenis Pegawai</p>
                <p class="text-sm text-gray-900 mt-1">{{ $pegawai->jenis_pegawai }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Status Kepegawaian</p>
                <p class="text-sm text-gray-900 mt-1">{{ $pegawai->status_kepegawaian }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Golongan</p>
                <p class="text-sm text-gray-900 mt-1">{{ $pegawai->golongan ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Jabatan</p>
                <p class="text-sm text-gray-900 mt-1">{{ $pegawai->jabatan ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pendidikan Terakhir</p>
                <p class="text-sm text-gray-900 mt-1">{{ $pegawai->pendidikan_terakhir ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Jurusan Pendidikan</p>
                <p class="text-sm text-gray-900 mt-1">{{ $pegawai->jurusan_pendidikan ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Tanggal Bergabung</p>
                <p class="text-sm text-gray-900 mt-1">{{ $pegawai->tanggal_bergabung?->format('d/m/Y') ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</p>
                <p class="text-sm text-gray-900 mt-1">
                    <x-chip variant="{{ $pegawai->status == 'Aktif' ? 'completed' : 'not-started' }}" type="status">{{ $pegawai->status }}</x-chip>
                </p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Nomor Rekening</p>
                <p class="text-sm text-gray-900 mt-1">{{ $pegawai->nomor_rekening ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama Bank</p>
                <p class="text-sm text-gray-900 mt-1">{{ $pegawai->nama_bank ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">NPWP</p>
                <p class="text-sm text-gray-900 mt-1">{{ $pegawai->npwp ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Foto</p>
                @if ($pegawai->foto)
                    <img src="{{ asset('storage/' . $pegawai->foto) }}" alt="Foto {{ $pegawai->nama_lengkap }}" class="mt-1 w-24 h-24 object-cover rounded-radius-md">
                @else
                    <p class="text-sm text-gray-900 mt-1">-</p>
                @endif
            </div>
        </div>
    </x-card>
</div>
@endsection
