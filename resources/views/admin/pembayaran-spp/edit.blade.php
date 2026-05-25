@extends('layouts.admin')

@section('title', 'Edit Pembayaran SPP')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('admin.pembayaran-spp.update', $pembayaranSpp) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <x-card title="Edit Pembayaran SPP" subtitle="Perbarui data pembayaran SPP">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="tagihan_id" class="block text-sm font-medium text-gray-700 mb-1">Tagihan <span class="text-error">*</span></label>
                        <select name="tagihan_id" id="tagihan_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Tagihan --</option>
                            @foreach ($tagihan as $t)
                                <option value="{{ $t->id }}" {{ old('tagihan_id', $pembayaranSpp->tagihan_id) == $t->id ? 'selected' : '' }}>
                                    {{ $t->siswa?->nama_lengkap ?? '-' }} - {{ $t->bulan }}/{{ $t->tahun }} - Rp {{ number_format($t->total, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                        @error('tagihan_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="siswa_id" class="block text-sm font-medium text-gray-700 mb-1">Siswa <span class="text-error">*</span></label>
                        <select name="siswa_id" id="siswa_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Siswa --</option>
                            @foreach ($siswa as $s)
                                <option value="{{ $s->id }}" {{ old('siswa_id', $pembayaranSpp->siswa_id) == $s->id ? 'selected' : '' }}>{{ $s->nama_lengkap }} ({{ $s->nisn }})</option>
                            @endforeach
                        </select>
                        @error('siswa_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="nomor_kwitansi" class="block text-sm font-medium text-gray-700 mb-1">Nomor Kwitansi <span class="text-error">*</span></label>
                        <input type="text" name="nomor_kwitansi" id="nomor_kwitansi" value="{{ old('nomor_kwitansi', $pembayaranSpp->nomor_kwitansi) }}" placeholder="contoh: KW-2026-001" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('nomor_kwitansi') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="tanggal_bayar" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Bayar <span class="text-error">*</span></label>
                        <input type="date" name="tanggal_bayar" id="tanggal_bayar" value="{{ old('tanggal_bayar', $pembayaranSpp->tanggal_bayar?->format('Y-m-d')) }}" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('tanggal_bayar') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="nominal_bayar" class="block text-sm font-medium text-gray-700 mb-1">Nominal Bayar <span class="text-error">*</span></label>
                        <input type="number" name="nominal_bayar" id="nominal_bayar" value="{{ old('nominal_bayar', $pembayaranSpp->nominal_bayar) }}" min="0" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('nominal_bayar') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="metode_bayar" class="block text-sm font-medium text-gray-700 mb-1">Metode Bayar <span class="text-error">*</span></label>
                        <select name="metode_bayar" id="metode_bayar" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Metode --</option>
                            <option value="Tunai" {{ old('metode_bayar', $pembayaranSpp->metode_bayar) == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                            <option value="Transfer" {{ old('metode_bayar', $pembayaranSpp->metode_bayar) == 'Transfer' ? 'selected' : '' }}>Transfer</option>
                            <option value="QRIS" {{ old('metode_bayar', $pembayaranSpp->metode_bayar) == 'QRIS' ? 'selected' : '' }}>QRIS</option>
                        </select>
                        @error('metode_bayar') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="bukti_bayar" class="block text-sm font-medium text-gray-700 mb-1">Bukti Bayar</label>
                        @if ($pembayaranSpp->bukti_bayar)
                            <div class="mb-2">
                                <a href="{{ asset('storage/' . $pembayaranSpp->bukti_bayar) }}" target="_blank" class="text-sm text-primary hover:underline">Lihat bukti bayar saat ini</a>
                            </div>
                        @endif
                        <input type="file" name="bukti_bayar" id="bukti_bayar" accept="image/*,.pdf" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all file:mr-3 file:py-1.5 file:px-3 file:rounded-radius-sm file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-white hover:file:bg-primary-hover">
                        @error('bukti_bayar') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="catatan" class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                        <textarea name="catatan" id="catatan" rows="3" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">{{ old('catatan', $pembayaranSpp->catatan) }}</textarea>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <a href="{{ route('admin.pembayaran-spp.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
                    <x-button type="submit" variant="primary" size="md">Simpan</x-button>
                </div>
            </x-card>
        </form>
    </div>
@endsection
