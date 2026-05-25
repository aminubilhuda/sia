@extends('layouts.admin')

@section('title', 'Detail Rekap Nilai')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
            <div>
                <h2 class="text-lg font-semibold text-gray-900 font-headline">Detail Rekap Nilai</h2>
                <p class="text-sm text-gray-500">Informasi rekap nilai siswa</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.rekap-nilai.edit', $rekapNilai) }}">
                    <x-button variant="secondary" size="sm">Edit</x-button>
                </a>
                <a href="{{ route('admin.rekap-nilai.index') }}">
                    <x-button variant="ghost" size="sm">Kembali</x-button>
                </a>
            </div>
        </div>

        <x-card>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Siswa</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $rekapNilai->siswa?->nama_lengkap ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Mata Pelajaran</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $rekapNilai->mataPelajaran?->nama ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Kelas</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $rekapNilai->kelas?->nama_kelas ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Tahun Pelajaran</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $rekapNilai->tahunPelajaran?->nama ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Semester</p>
                    <p class="text-sm text-gray-900 mt-1">Semester {{ $rekapNilai->semester }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Nilai Pengetahuan</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $rekapNilai->nilai_pengetahuan ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Nilai Keterampilan</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $rekapNilai->nilai_keterampilan ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Nilai Sikap Spiritual</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $rekapNilai->nilai_sikap_spiritual ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Nilai Sikap Sosial</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $rekapNilai->nilai_sikap_sosial ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Nilai Akhir</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $rekapNilai->nilai_akhir ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Predikat</p>
                    <p class="mt-1">
                        <x-chip class="bg-blue-100 text-blue-700">{{ $rekapNilai->predikat ?? '-' }}</x-chip>
                    </p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Tuntas</p>
                    <p class="mt-1">
                        @if ($rekapNilai->tuntas)
                            <x-chip class="bg-green-100 text-green-700">Tuntas</x-chip>
                        @else
                            <x-chip class="bg-red-100 text-red-700">Belum Tuntas</x-chip>
                        @endif
                    </p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Deskripsi</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $rekapNilai->deskripsi ?? '-' }}</p>
                </div>
            </div>
        </x-card>
    </div>
@endsection
