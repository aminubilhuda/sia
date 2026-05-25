@extends('layouts.admin')

@section('title', 'Tambah Kurikulum')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('admin.kurikulum.store') }}" method="POST">
            @csrf
            <x-card title="Tambah Kurikulum" subtitle="Buat kurikulum baru">
                <div class="grid grid-cols-1 gap-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="kode" class="block text-sm font-medium text-gray-700 mb-1">Kode <span class="text-error">*</span></label>
                            <input type="text" name="kode" id="kode" value="{{ old('kode') }}" placeholder="contoh: K13" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            @error('kode') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Kurikulum <span class="text-error">*</span></label>
                            <input type="text" name="nama" id="nama" value="{{ old('nama') }}" placeholder="contoh: Kurikulum 2013" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            @error('nama') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                        <textarea name="deskripsi" id="deskripsi" rows="3" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">{{ old('deskripsi') }}</textarea>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="tipe_penilaian" class="block text-sm font-medium text-gray-700 mb-1">Tipe Penilaian <span class="text-error">*</span></label>
                            <select name="tipe_penilaian" id="tipe_penilaian" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Pilih Tipe --</option>
                                <option value="KKM" {{ old('tipe_penilaian') == 'KKM' ? 'selected' : '' }}>KKM (Kriteria Ketuntasan Minimal)</option>
                                <option value="CP" {{ old('tipe_penilaian') == 'CP' ? 'selected' : '' }}>CP (Capaian Pembelajaran)</option>
                            </select>
                            @error('tipe_penilaian') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="tipe_rapor" class="block text-sm font-medium text-gray-700 mb-1">Tipe Rapor <span class="text-error">*</span></label>
                            <select name="tipe_rapor" id="tipe_rapor" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Pilih Tipe --</option>
                                <option value="A" {{ old('tipe_rapor') == 'A' ? 'selected' : '' }}>Tipe A</option>
                                <option value="B" {{ old('tipe_rapor') == 'B' ? 'selected' : '' }}>Tipe B</option>
                            </select>
                            @error('tipe_rapor') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label for="komponen_nilai" class="block text-sm font-medium text-gray-700 mb-1">Komponen Nilai (JSON)</label>
                        <textarea name="komponen_nilai" id="komponen_nilai" rows="4" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm font-mono focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all" placeholder='{"komponen": "Nama Komponen", "bobot": 50}'>{{ old('komponen_nilai') }}</textarea>
                        @error('komponen_nilai') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="bobot_nilai" class="block text-sm font-medium text-gray-700 mb-1">Bobot Nilai (JSON)</label>
                        <textarea name="bobot_nilai" id="bobot_nilai" rows="4" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm font-mono focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all" placeholder='{"nilai_min": 0, "nilai_maks": 100}'>{{ old('bobot_nilai') }}</textarea>
                        @error('bobot_nilai') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active') ? 'checked' : '' }} class="w-4 h-4 rounded-radius-sm border-gray-300 text-primary focus:ring-primary/30">
                            <span class="text-sm font-medium text-gray-700">Aktifkan kurikulum ini</span>
                        </label>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <a href="{{ route('admin.kurikulum.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
                    <x-button type="submit" variant="primary" size="md">Simpan</x-button>
                </div>
            </x-card>
        </form>
    </div>
@endsection
