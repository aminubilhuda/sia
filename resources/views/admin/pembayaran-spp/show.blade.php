@extends('layouts.admin')

@section('title', 'Detail Pembayaran SPP')

@section('content')
    @php
        $bulanList = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    @endphp

    <div class="max-w-2xl mx-auto">
        <x-card title="Detail Pembayaran SPP">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Nomor Kwitansi</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $pembayaranSpp->nomor_kwitansi }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Siswa</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $pembayaranSpp->tagihan?->siswa?->nama_lengkap ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Tagihan</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $bulanList[($pembayaranSpp->tagihan?->bulan ?? 1) - 1] }} {{ $pembayaranSpp->tagihan?->tahun ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Tanggal Bayar</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $pembayaranSpp->tanggal_bayar?->format('d/m/Y') ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Nominal Bayar</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">Rp {{ number_format($pembayaranSpp->nominal_bayar, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Metode Bayar</p>
                    <p class="text-sm font-medium mt-1">
                        <x-chip variant="{{ $pembayaranSpp->metode_bayar == 'Transfer' ? 'info' : 'primary' }}">{{ $pembayaranSpp->metode_bayar }}</x-chip>
                    </p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Diterima Oleh</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $pembayaranSpp->diterimaOleh?->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Bukti Bayar</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">
                        @if ($pembayaranSpp->bukti_bayar)
                            <a href="{{ asset('storage/' . $pembayaranSpp->bukti_bayar) }}" target="_blank" class="text-primary hover:underline">Lihat Bukti</a>
                        @else
                            -
                        @endif
                    </p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Catatan</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $pembayaranSpp->catatan ?? '-' }}</p>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between">
                <a href="{{ route('admin.pembayaran-spp.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Kembali</a>
                <a href="{{ route('admin.pembayaran-spp.edit', $pembayaranSpp) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-radius-md hover:bg-primary-hover transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                    Edit
                </a>
            </div>
        </x-card>
    </div>
@endsection
