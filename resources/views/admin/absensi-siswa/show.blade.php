@extends('layouts.admin')

@section('title', 'Detail Absensi Siswa')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
            <div>
                <h2 class="text-lg font-semibold text-gray-900 font-headline">Detail Absensi Siswa</h2>
                <p class="text-sm text-gray-500">Informasi absensi siswa</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.absensi-siswa.edit', $absensiSiswa) }}">
                    <x-button variant="secondary" size="sm">Edit</x-button>
                </a>
                <a href="{{ route('admin.absensi-siswa.index') }}">
                    <x-button variant="ghost" size="sm">Kembali</x-button>
                </a>
            </div>
        </div>

        <x-card>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Siswa</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $absensiSiswa->siswa?->nama_lengkap ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Kelas</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $absensiSiswa->kelas?->nama_kelas ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Mata Pelajaran</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $absensiSiswa->mataPelajaran?->nama ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Tahun Pelajaran</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $absensiSiswa->tahunPelajaran?->nama ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Tanggal</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $absensiSiswa->tanggal?->format('d/m/Y') ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Jam Ke</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $absensiSiswa->jam_ke ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</p>
                    <p class="mt-1">
                        @php
                            $statusColors = [
                                'Hadir' => 'bg-green-100 text-green-700',
                                'Sakit' => 'bg-yellow-100 text-yellow-700',
                                'Izin' => 'bg-blue-100 text-blue-700',
                                'Alpa' => 'bg-red-100 text-red-700',
                            ];
                            $color = $statusColors[$absensiSiswa->status] ?? 'bg-gray-100 text-gray-700';
                        @endphp
                        <x-chip class="{{ $color }}">{{ $absensiSiswa->status }}</x-chip>
                    </p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Keterangan</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $absensiSiswa->keterangan ?? '-' }}</p>
                </div>
            </div>
        </x-card>
    </div>
@endsection
