@extends('layouts.admin')

@section('title', 'Edit Template Rapor')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('admin.template-rapor.update', $templateRapor) }}" method="POST">
            @csrf
            @method('PUT')
            <x-card title="Edit Template Rapor" subtitle="Perbarui data template rapor">
                <div class="grid grid-cols-1 gap-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="kurikulum_id" class="block text-sm font-medium text-gray-700 mb-1">Kurikulum <span class="text-error">*</span></label>
                            <select name="kurikulum_id" id="kurikulum_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Pilih Kurikulum --</option>
                                @foreach ($kurikulums as $kurikulum)
                                    <option value="{{ $kurikulum->id }}" {{ old('kurikulum_id', $templateRapor->kurikulum_id) == $kurikulum->id ? 'selected' : '' }}>{{ $kurikulum->nama }} ({{ $kurikulum->kode }})</option>
                                @endforeach
                            </select>
                            @error('kurikulum_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="tipe" class="block text-sm font-medium text-gray-700 mb-1">Tipe <span class="text-error">*</span></label>
                            <select name="tipe" id="tipe" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Pilih Tipe --</option>
                                <option value="A" {{ old('tipe', $templateRapor->tipe) == 'A' ? 'selected' : '' }}>Tipe A (K-13 / KKM)</option>
                                <option value="B" {{ old('tipe', $templateRapor->tipe) == 'B' ? 'selected' : '' }}>Tipe B (Kurikulum Merdeka)</option>
                            </select>
                            @error('tipe') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Template <span class="text-error">*</span></label>
                        <input type="text" name="nama" id="nama" value="{{ old('nama', $templateRapor->nama) }}" placeholder="contoh: Rapor K-13 SD" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('nama') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="jenjang" class="block text-sm font-medium text-gray-700 mb-1">Jenjang <span class="text-error">*</span></label>
                        <select name="jenjang" id="jenjang" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Jenjang --</option>
                            <option value="SD" {{ old('jenjang', $templateRapor->jenjang) == 'SD' ? 'selected' : '' }}>SD</option>
                            <option value="SMP" {{ old('jenjang', $templateRapor->jenjang) == 'SMP' ? 'selected' : '' }}>SMP</option>
                            <option value="SMA" {{ old('jenjang', $templateRapor->jenjang) == 'SMA' ? 'selected' : '' }}>SMA</option>
                            <option value="SMK" {{ old('jenjang', $templateRapor->jenjang) == 'SMK' ? 'selected' : '' }}>SMK</option>
                            <option value="MI" {{ old('jenjang', $templateRapor->jenjang) == 'MI' ? 'selected' : '' }}>MI</option>
                            <option value="MTs" {{ old('jenjang', $templateRapor->jenjang) == 'MTs' ? 'selected' : '' }}>MTs</option>
                            <option value="MA" {{ old('jenjang', $templateRapor->jenjang) == 'MA' ? 'selected' : '' }}>MA</option>
                        </select>
                        @error('jenjang') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="template_path" class="block text-sm font-medium text-gray-700 mb-1">Template Path</label>
                        <input type="text" name="template_path" id="template_path" value="{{ old('template_path', $templateRapor->template_path) }}" placeholder="contoh: admin.rapor.pdf.tipe-a" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        <p class="mt-1 text-xs text-gray-400">Path view blade yang digunakan sebagai template PDF.</p>
                        @error('template_path') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="konfigurasi" class="block text-sm font-medium text-gray-700 mb-1">Konfigurasi (JSON)</label>
                        <textarea name="konfigurasi" id="konfigurasi" rows="5" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm font-mono focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all" placeholder='{"kkm": 75, "predikat": ["A","B","C","D"]}'>{{ old('konfigurasi', is_string($templateRapor->konfigurasi) ? $templateRapor->konfigurasi : json_encode($templateRapor->konfigurasi)) }}</textarea>
                        <p class="mt-1 text-xs text-gray-400">Konfigurasi tambahan dalam format JSON.</p>
                        @error('konfigurasi') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $templateRapor->is_active) ? 'checked' : '' }} class="w-4 h-4 rounded-radius-sm border-gray-300 text-primary focus:ring-primary/30">
                            <span class="text-sm font-medium text-gray-700">Aktifkan template ini</span>
                        </label>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <a href="{{ route('admin.template-rapor.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
                    <x-button type="submit" variant="primary" size="md">Simpan</x-button>
                </div>
            </x-card>
        </form>
    </div>
@endsection
