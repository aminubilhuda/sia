@extends('layouts.admin')

@section('title', 'Edit Detail Gaji')

@section('content')
    @php
        $bulanList = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    @endphp

    <div class="max-w-2xl mx-auto">
        <form action="{{ route('admin.detail-gaji.update', $detailGaji) }}" method="POST">
            @csrf
            @method('PUT')
            <x-card title="Edit Detail Gaji" subtitle="Perbarui rincian komponen gaji">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="gaji_pegawai_id" class="block text-sm font-medium text-gray-700 mb-1">Gaji Pegawai <span class="text-error">*</span></label>
                        <select name="gaji_pegawai_id" id="gaji_pegawai_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Gaji Pegawai --</option>
                            @foreach ($gajiPegawai as $gp)
                                <option value="{{ $gp->id }}" {{ old('gaji_pegawai_id', $detailGaji->gaji_pegawai_id) == $gp->id ? 'selected' : '' }}>
                                    {{ $gp->pegawai?->nama_lengkap ?? '-' }} - {{ $bulanList[$gp->periode_bulan - 1] ?? '-' }} {{ $gp->periode_tahun }}
                                </option>
                            @endforeach
                        </select>
                        @error('gaji_pegawai_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="komponen_gaji_id" class="block text-sm font-medium text-gray-700 mb-1">Komponen Gaji <span class="text-error">*</span></label>
                        <select name="komponen_gaji_id" id="komponen_gaji_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Komponen --</option>
                            @foreach ($komponenGaji as $kg)
                                <option value="{{ $kg->id }}" {{ old('komponen_gaji_id', $detailGaji->komponen_gaji_id) == $kg->id ? 'selected' : '' }}>{{ $kg->nama }} ({{ $kg->tipe }})</option>
                            @endforeach
                        </select>
                        @error('komponen_gaji_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="nominal" class="block text-sm font-medium text-gray-700 mb-1">Nominal <span class="text-error">*</span></label>
                        <input type="number" name="nominal" id="nominal" value="{{ old('nominal', $detailGaji->nominal) }}" min="0" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('nominal') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" rows="3" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">{{ old('keterangan', $detailGaji->keterangan) }}</textarea>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <a href="{{ route('admin.detail-gaji.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
                    <x-button type="submit" variant="primary" size="md">Simpan</x-button>
                </div>
            </x-card>
        </form>
    </div>
@endsection
