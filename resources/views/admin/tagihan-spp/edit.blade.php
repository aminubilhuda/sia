@extends('layouts.admin')

@section('title', 'Edit Tagihan SPP')

@section('content')
    @php
        $bulanList = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    @endphp

    <div class="max-w-2xl mx-auto">
        <form action="{{ route('admin.tagihan-spp.update', $tagihan) }}" method="POST">
            @csrf
            @method('PUT')
            <x-card title="Edit Tagihan SPP" subtitle="Perbarui data tagihan SPP">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="siswa_id" class="block text-sm font-medium text-gray-700 mb-1">Siswa <span class="text-error">*</span></label>
                        <select name="siswa_id" id="siswa_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Siswa --</option>
                            @foreach ($siswa as $s)
                                <option value="{{ $s->id }}" {{ old('siswa_id', $tagihan->siswa_id) == $s->id ? 'selected' : '' }}>{{ $s->nama_lengkap }} ({{ $s->nisn }})</option>
                            @endforeach
                        </select>
                        @error('siswa_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="tahun_pelajaran_id" class="block text-sm font-medium text-gray-700 mb-1">Tahun Pelajaran <span class="text-error">*</span></label>
                        <select name="tahun_pelajaran_id" id="tahun_pelajaran_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Tahun Pelajaran --</option>
                            @foreach ($tahunPelajarans as $tp)
                                <option value="{{ $tp->id }}" {{ old('tahun_pelajaran_id', $tagihan->tahun_pelajaran_id) == $tp->id ? 'selected' : '' }}>{{ $tp->nama }}</option>
                            @endforeach
                        </select>
                        @error('tahun_pelajaran_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="bulan" class="block text-sm font-medium text-gray-700 mb-1">Bulan <span class="text-error">*</span></label>
                        <select name="bulan" id="bulan" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Bulan --</option>
                            @foreach ($bulanList as $index => $nama)
                                <option value="{{ $index + 1 }}" {{ old('bulan', $tagihan->bulan) == $index + 1 ? 'selected' : '' }}>{{ $nama }}</option>
                            @endforeach
                        </select>
                        @error('bulan') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="tahun" class="block text-sm font-medium text-gray-700 mb-1">Tahun <span class="text-error">*</span></label>
                        <input type="number" name="tahun" id="tahun" value="{{ old('tahun', $tagihan->tahun) }}" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('tahun') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="tarif_spp_id" class="block text-sm font-medium text-gray-700 mb-1">Tarif SPP <span class="text-error">*</span></label>
                        <select name="tarif_spp_id" id="tarif_spp_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Tarif --</option>
                            @foreach ($tarifSpp as $t)
                                <option value="{{ $t->id }}" {{ old('tarif_spp_id', $tagihan->tarif_spp_id) == $t->id ? 'selected' : '' }}>{{ $t->nama_tarif }} - Rp {{ number_format($t->nominal, 0, ',', '.') }}</option>
                            @endforeach
                        </select>
                        @error('tarif_spp_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="nominal_tagihan" class="block text-sm font-medium text-gray-700 mb-1">Nominal Tagihan <span class="text-error">*</span></label>
                        <input type="number" name="nominal_tagihan" id="nominal_tagihan" value="{{ old('nominal_tagihan', $tagihan->nominal_tagihan) }}" min="0" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('nominal_tagihan') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="diskon" class="block text-sm font-medium text-gray-700 mb-1">Diskon</label>
                        <input type="number" name="diskon" id="diskon" value="{{ old('diskon', $tagihan->diskon) }}" min="0" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                    </div>
                    <div>
                        <label for="denda" class="block text-sm font-medium text-gray-700 mb-1">Denda</label>
                        <input type="number" name="denda" id="denda" value="{{ old('denda', $tagihan->denda) }}" min="0" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                    </div>
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-error">*</span></label>
                        <select name="status" id="status" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Status --</option>
                            <option value="Belum Lunas" {{ old('status', $tagihan->status) == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                            <option value="Lunas" {{ old('status', $tagihan->status) == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                        </select>
                        @error('status') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="tanggal_jatuh_tempo" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Jatuh Tempo <span class="text-error">*</span></label>
                        <input type="date" name="tanggal_jatuh_tempo" id="tanggal_jatuh_tempo" value="{{ old('tanggal_jatuh_tempo', $tagihan->tanggal_jatuh_tempo?->format('Y-m-d')) }}" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('tanggal_jatuh_tempo') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <a href="{{ route('admin.tagihan-spp.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
                    <x-button type="submit" variant="primary" size="md">Simpan</x-button>
                </div>
            </x-card>
        </form>
    </div>
@endsection
