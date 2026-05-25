@extends('layouts.admin')

@section('title', 'Edit Tarif SPP')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('admin.tarif-spp.update', $tarifSpp) }}" method="POST">
            @csrf
            @method('PUT')
            <x-card title="Edit Tarif SPP" subtitle="Perbarui data tarif SPP">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="tahun_pelajaran_id" class="block text-sm font-medium text-gray-700 mb-1">Tahun Pelajaran <span class="text-error">*</span></label>
                        <select name="tahun_pelajaran_id" id="tahun_pelajaran_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Tahun Pelajaran --</option>
                            @foreach ($tahunPelajarans as $tp)
                                <option value="{{ $tp->id }}" {{ old('tahun_pelajaran_id', $tarifSpp->tahun_pelajaran_id) == $tp->id ? 'selected' : '' }}>{{ $tp->nama }}</option>
                            @endforeach
                        </select>
                        @error('tahun_pelajaran_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="tingkat" class="block text-sm font-medium text-gray-700 mb-1">Tingkat <span class="text-error">*</span></label>
                        <select name="tingkat" id="tingkat" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Tingkat --</option>
                            @for ($i = 1; $i <= 3; $i++)
                                <option value="{{ $i }}" {{ old('tingkat', $tarifSpp->tingkat) == $i ? 'selected' : '' }}>Kelas {{ $i }}</option>
                            @endfor
                        </select>
                        @error('tingkat') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="nama_tarif" class="block text-sm font-medium text-gray-700 mb-1">Nama Tarif <span class="text-error">*</span></label>
                        <input type="text" name="nama_tarif" id="nama_tarif" value="{{ old('nama_tarif', $tarifSpp->nama_tarif) }}" placeholder="contoh: SPP Reguler" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('nama_tarif') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="nominal" class="block text-sm font-medium text-gray-700 mb-1">Nominal <span class="text-error">*</span></label>
                        <input type="number" name="nominal" id="nominal" value="{{ old('nominal', $tarifSpp->nominal) }}" min="0" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('nominal') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" rows="3" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">{{ old('keterangan', $tarifSpp->keterangan) }}</textarea>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <a href="{{ route('admin.tarif-spp.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
                    <x-button type="submit" variant="primary" size="md">Simpan</x-button>
                </div>
            </x-card>
        </form>
    </div>
@endsection
