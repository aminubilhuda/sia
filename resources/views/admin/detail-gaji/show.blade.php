@extends('layouts.admin')

@section('title', 'Detail Gaji')

@section('content')
    @php
        $bulanList = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    @endphp

    <div class="max-w-2xl mx-auto">
        <x-card title="Detail Gaji">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Gaji Pegawai</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $detailGaji->gajiPegawai?->pegawai?->nama_lengkap ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Periode</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">
                        {{ $bulanList[($detailGaji->gajiPegawai?->periode_bulan ?? 1) - 1] }} {{ $detailGaji->gajiPegawai?->periode_tahun ?? '-' }}
                    </p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Komponen Gaji</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $detailGaji->komponenGaji?->nama ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Tipe Komponen</p>
                    <p class="text-sm font-medium mt-1">
                        @if ($detailGaji->komponenGaji?->tipe == 'penghasilan')
                            <x-chip variant="success">Penghasilan</x-chip>
                        @else
                            <x-chip variant="danger">Potongan</x-chip>
                        @endif
                    </p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Nominal</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">Rp {{ number_format($detailGaji->nominal, 0, ',', '.') }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Keterangan</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $detailGaji->keterangan ?? '-' }}</p>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between">
                <a href="{{ route('admin.detail-gaji.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Kembali</a>
                <a href="{{ route('admin.detail-gaji.edit', $detailGaji) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-radius-md hover:bg-primary-hover transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                    Edit
                </a>
            </div>
        </x-card>
    </div>
@endsection
