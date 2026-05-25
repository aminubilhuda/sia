@extends('layouts.admin')

@section('title', 'Edit Gaji Pegawai')

@section('content')
    @php
        $bulanList = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    @endphp

    <div class="max-w-2xl mx-auto">
        <form action="{{ route('admin.gaji-pegawai.update', $gajiPegawai) }}" method="POST">
            @csrf
            @method('PUT')
            <x-card title="Edit Gaji Pegawai" subtitle="Perbarui data gaji pegawai">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="pegawai_id" class="block text-sm font-medium text-gray-700 mb-1">Pegawai <span class="text-error">*</span></label>
                        <select name="pegawai_id" id="pegawai_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Pegawai --</option>
                            @foreach ($pegawai as $p)
                                <option value="{{ $p->id }}" {{ old('pegawai_id', $gajiPegawai->pegawai_id) == $p->id ? 'selected' : '' }}>{{ $p->nama_lengkap }} ({{ $p->nip ?? '-' }})</option>
                            @endforeach
                        </select>
                        @error('pegawai_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="periode_bulan" class="block text-sm font-medium text-gray-700 mb-1">Periode Bulan <span class="text-error">*</span></label>
                        <select name="periode_bulan" id="periode_bulan" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Bulan --</option>
                            @foreach ($bulanList as $index => $nama)
                                <option value="{{ $index + 1 }}" {{ old('periode_bulan', $gajiPegawai->periode_bulan) == $index + 1 ? 'selected' : '' }}>{{ $nama }}</option>
                            @endforeach
                        </select>
                        @error('periode_bulan') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="periode_tahun" class="block text-sm font-medium text-gray-700 mb-1">Periode Tahun <span class="text-error">*</span></label>
                        <input type="number" name="periode_tahun" id="periode_tahun" value="{{ old('periode_tahun', $gajiPegawai->periode_tahun) }}" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('periode_tahun') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="total_penghasilan" class="block text-sm font-medium text-gray-700 mb-1">Total Penghasilan <span class="text-error">*</span></label>
                        <input type="number" name="total_penghasilan" id="total_penghasilan" value="{{ old('total_penghasilan', $gajiPegawai->total_penghasilan) }}" min="0" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('total_penghasilan') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="total_potongan" class="block text-sm font-medium text-gray-700 mb-1">Total Potongan <span class="text-error">*</span></label>
                        <input type="number" name="total_potongan" id="total_potongan" value="{{ old('total_potongan', $gajiPegawai->total_potongan) }}" min="0" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('total_potongan') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-error">*</span></label>
                        <select name="status" id="status" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Status --</option>
                            <option value="Draft" {{ old('status', $gajiPegawai->status) == 'Draft' ? 'selected' : '' }}>Draft</option>
                            <option value="Dibayar" {{ old('status', $gajiPegawai->status) == 'Dibayar' ? 'selected' : '' }}>Dibayar</option>
                        </select>
                        @error('status') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="tanggal_bayar" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Bayar</label>
                        <input type="date" name="tanggal_bayar" id="tanggal_bayar" value="{{ old('tanggal_bayar', $gajiPegawai->tanggal_bayar?->format('Y-m-d')) }}" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                    </div>
                    <div>
                        <label for="metode_bayar" class="block text-sm font-medium text-gray-700 mb-1">Metode Bayar</label>
                        <select name="metode_bayar" id="metode_bayar" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Metode --</option>
                            <option value="Tunai" {{ old('metode_bayar', $gajiPegawai->metode_bayar) == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                            <option value="Transfer" {{ old('metode_bayar', $gajiPegawai->metode_bayar) == 'Transfer' ? 'selected' : '' }}>Transfer</option>
                        </select>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <a href="{{ route('admin.gaji-pegawai.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
                    <x-button type="submit" variant="primary" size="md">Simpan</x-button>
                </div>
            </x-card>
        </form>
    </div>
@endsection
