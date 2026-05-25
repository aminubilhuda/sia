@extends('layouts.admin')

@section('title', 'Detail Siswa')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-900 font-headline">Detail Siswa</h2>
            <p class="text-sm text-gray-500">Informasi lengkap siswa</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.siswa.edit', $siswa) }}">
                <x-button variant="secondary" size="sm">Edit</x-button>
            </a>
            <a href="{{ route('admin.siswa.index') }}">
                <x-button variant="ghost" size="sm">Kembali</x-button>
            </a>
        </div>
    </div>

    <x-card>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">NISN</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswa->nisn ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">NIS</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswa->nis ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama Lengkap</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswa->nama_lengkap }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama Panggilan</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswa->nama_panggilan ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Jenis Kelamin</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Agama</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswa->agama ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Tempat Lahir</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswa->tempat_lahir ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Tanggal Lahir</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswa->tanggal_lahir?->format('d/m/Y') ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Anak Ke</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswa->anak_ke ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Jumlah Saudara</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswa->jumlah_saudara ?? '-' }}</p>
            </div>
            <div class="md:col-span-2">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Alamat</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswa->alamat ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">RT / RW</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswa->rt ?? '-' }} / {{ $siswa->rw ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Kelurahan</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswa->kelurahan ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Kecamatan</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswa->kecamatan ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Kota</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswa->kota ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Provinsi</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswa->provinsi ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Kode Pos</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswa->kode_pos ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Telepon</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswa->telepon ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Email</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswa->email ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Tinggi Badan</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswa->tinggi_badan ? $siswa->tinggi_badan . ' cm' : '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Berat Badan</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswa->berat_badan ? $siswa->berat_badan . ' kg' : '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Golongan Darah</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswa->golongan_darah ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Kebutuhan Khusus</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswa->kebutuhan_khusus ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Asal Sekolah</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswa->asal_sekolah ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Tanggal Masuk</p>
                <p class="text-sm text-gray-900 mt-1">{{ $siswa->tanggal_masuk?->format('d/m/Y') ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</p>
                <p class="text-sm text-gray-900 mt-1">
                    <x-chip variant="{{ $siswa->status == 'Aktif' ? 'completed' : 'not-started' }}" type="status">{{ $siswa->status }}</x-chip>
                </p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Foto</p>
                @if ($siswa->foto)
                    <img src="{{ asset('storage/' . $siswa->foto) }}" alt="Foto {{ $siswa->nama_lengkap }}" class="mt-1 w-24 h-24 object-cover rounded-radius-md">
                @else
                    <p class="text-sm text-gray-900 mt-1">-</p>
                @endif
            </div>
        </div>
    </x-card>
</div>
@endsection
