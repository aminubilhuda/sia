@extends('layouts.admin')

@section('title', 'Detail Tagihan SPP')

@section('content')
    @php
        $bulanList = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    @endphp

    <div class="max-w-2xl mx-auto">
        <x-card title="Detail Tagihan SPP">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Siswa</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $tagihan->siswa?->nama_lengkap ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Tahun Pelajaran</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $tagihan->tahunPelajaran?->nama ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Bulan / Tahun</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $bulanList[$tagihan->bulan - 1] ?? '-' }} {{ $tagihan->tahun }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Tarif SPP</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $tagihan->tarifSpp?->nama_tarif ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Nominal Tagihan</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">Rp {{ number_format($tagihan->nominal_tagihan, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Diskon</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">Rp {{ number_format($tagihan->diskon, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Denda</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">Rp {{ number_format($tagihan->denda, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Total</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">Rp {{ number_format($tagihan->total, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Status</p>
                    <p class="text-sm font-medium mt-1">
                        @if ($tagihan->status == 'Lunas')
                            <x-chip variant="success">Lunas</x-chip>
                        @elseif ($tagihan->status == 'Terbayar Sebagian')
                            <x-chip variant="warning">Terbayar Sebagian</x-chip>
                        @else
                            <x-chip variant="danger">Belum Lunas</x-chip>
                        @endif
                    </p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Tanggal Jatuh Tempo</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $tagihan->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}</p>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between">
                <a href="{{ route('admin.tagihan-spp.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Kembali</a>
                <a href="{{ route('admin.tagihan-spp.edit', $tagihan) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-radius-md hover:bg-primary-hover transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                    Edit
                </a>
            </div>
        </x-card>
    </div>
@endsection
