@extends('layouts.admin')

@section('title', 'Detail Anggota Kelas')

@section('content')
<div class="max-w-2xl mx-auto">
    <a href="{{ route('admin.siswa-kelas.index') }}" class="text-sm text-gray-500 hover:text-gray-700 mb-4 inline-block">← Kembali ke Anggota Kelas</a>

    <x-card title="Detail Anggota Kelas">
        <div class="grid grid-cols-2 gap-4">
            <div class="bg-gray-50 rounded-radius-md p-3">
                <p class="text-xs text-gray-500">Kelas</p>
                <p class="text-sm font-medium mt-1">{{ $siswaKelas->kelas?->nama_kelas ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 rounded-radius-md p-3">
                <p class="text-xs text-gray-500">NISN</p>
                <p class="text-sm font-medium mt-1">{{ $siswaKelas->siswa?->nisn ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 rounded-radius-md p-3">
                <p class="text-xs text-gray-500">Nama Siswa</p>
                <p class="text-sm font-medium mt-1">{{ $siswaKelas->siswa?->nama_lengkap ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 rounded-radius-md p-3">
                <p class="text-xs text-gray-500">Nomor Absen</p>
                <p class="text-sm font-medium mt-1">{{ $siswaKelas->nomor_absen ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 rounded-radius-md p-3">
                <p class="text-xs text-gray-500">Semester</p>
                <p class="text-sm font-medium mt-1">{{ $siswaKelas->semester }}</p>
            </div>
            <div class="bg-gray-50 rounded-radius-md p-3">
                <p class="text-xs text-gray-500">Status</p>
                <p class="text-sm font-medium mt-1">{{ $siswaKelas->status }}</p>
            </div>
            <div class="bg-gray-50 rounded-radius-md p-3">
                <p class="text-xs text-gray-500">Tahun Pelajaran</p>
                <p class="text-sm font-medium mt-1">{{ $siswaKelas->tahunPelajaran?->nama ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 rounded-radius-md p-3">
                <p class="text-xs text-gray-500">Tanggal Masuk Kelas</p>
                <p class="text-sm font-medium mt-1">{{ $siswaKelas->tanggal_masuk_kelas?->format('d M Y') ?? '-' }}</p>
            </div>
        </div>
    </x-card>
</div>
@endsection
