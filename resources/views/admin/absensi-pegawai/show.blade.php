@extends('layouts.admin')

@section('title', 'Detail Absensi Pegawai')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
            <div>
                <h2 class="text-lg font-semibold text-gray-900 font-headline">Detail Absensi Pegawai</h2>
                <p class="text-sm text-gray-500">Informasi absensi pegawai</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.absensi-pegawai.edit', $absensiPegawai) }}">
                    <x-button variant="secondary" size="sm">Edit</x-button>
                </a>
                <a href="{{ route('admin.absensi-pegawai.index') }}">
                    <x-button variant="ghost" size="sm">Kembali</x-button>
                </a>
            </div>
        </div>

        <x-card>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pegawai</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $absensiPegawai->pegawai?->nama_lengkap ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Tanggal</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $absensiPegawai->tanggal?->format('d/m/Y') ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Jam Masuk</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $absensiPegawai->jam_masuk ? \Carbon\Carbon::parse($absensiPegawai->jam_masuk)->format('H:i') : '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Jam Keluar</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $absensiPegawai->jam_keluar ? \Carbon\Carbon::parse($absensiPegawai->jam_keluar)->format('H:i') : '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</p>
                    <p class="mt-1">
                        @php
                            $statusColors = [
                                'Hadir' => 'bg-green-100 text-green-700',
                                'Sakit' => 'bg-yellow-100 text-yellow-700',
                                'Izin' => 'bg-blue-100 text-blue-700',
                                'Cuti' => 'bg-purple-100 text-purple-700',
                                'Alpa' => 'bg-red-100 text-red-700',
                            ];
                            $color = $statusColors[$absensiPegawai->status] ?? 'bg-gray-100 text-gray-700';
                        @endphp
                        <x-chip class="{{ $color }}">{{ $absensiPegawai->status }}</x-chip>
                    </p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Keterlambatan</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $absensiPegawai->keterlambatan ? $absensiPegawai->keterlambatan . ' menit' : '-' }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Keterangan</p>
                    <p class="text-sm text-gray-900 mt-1">{{ $absensiPegawai->keterangan ?? '-' }}</p>
                </div>
            </div>
        </x-card>
    </div>
@endsection
