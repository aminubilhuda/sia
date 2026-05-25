@extends('layouts.admin')

@section('title', 'Edit Komponen Gaji')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('admin.komponen-gaji.update', $komponenGaji) }}" method="POST">
            @csrf
            @method('PUT')
            <x-card title="Edit Komponen Gaji" subtitle="Perbarui data komponen gaji">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama <span class="text-error">*</span></label>
                        <input type="text" name="nama" id="nama" value="{{ old('nama', $komponenGaji->nama) }}" placeholder="contoh: Gaji Pokok" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('nama') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="tipe" class="block text-sm font-medium text-gray-700 mb-1">Tipe <span class="text-error">*</span></label>
                        <select name="tipe" id="tipe" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Tipe --</option>
                            <option value="penghasilan" {{ old('tipe', $komponenGaji->tipe) == 'penghasilan' ? 'selected' : '' }}>Penghasilan</option>
                            <option value="potongan" {{ old('tipe', $komponenGaji->tipe) == 'potongan' ? 'selected' : '' }}>Potongan</option>
                        </select>
                        @error('tipe') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="kategori" class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-error">*</span></label>
                        <input type="text" name="kategori" id="kategori" value="{{ old('kategori', $komponenGaji->kategori) }}" placeholder="contoh: Gaji Bulanan" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('kategori') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="formula" class="block text-sm font-medium text-gray-700 mb-1">Formula</label>
                        <input type="text" name="formula" id="formula" value="{{ old('formula', $komponenGaji->formula) }}" placeholder="contoh: gaji_pokok * 1" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('formula') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <div class="flex items-start gap-3 mt-6">
                            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $komponenGaji->is_active) ? 'checked' : '' }} class="mt-1 w-4 h-4 rounded border-gray-300 text-primary focus:ring-primary">
                            <label for="is_active" class="text-sm font-medium text-gray-700">Aktif</label>
                        </div>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <a href="{{ route('admin.komponen-gaji.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
                    <x-button type="submit" variant="primary" size="md">Simpan</x-button>
                </div>
            </x-card>
        </form>
    </div>
@endsection
