@extends('layouts.admin')

@section('title', 'Edit Tahun Pelajaran')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('admin.tahun-pelajaran.update', $tahunPelajaran) }}" method="POST">
            @csrf
            @method('PUT')
            <x-card title="Edit Tahun Pelajaran" subtitle="Perbarui data tahun ajaran">
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Tahun Pelajaran <span class="text-error">*</span></label>
                        <input type="text" name="nama" id="nama" value="{{ old('nama', $tahunPelajaran->nama) }}" placeholder="contoh: 2025/2026" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('nama') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai <span class="text-error">*</span></label>
                            <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ old('tanggal_mulai', $tahunPelajaran->tanggal_mulai?->format('Y-m-d')) }}" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            @error('tanggal_mulai') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="tanggal_selesai" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Selesai <span class="text-error">*</span></label>
                            <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ old('tanggal_selesai', $tahunPelajaran->tanggal_selesai?->format('Y-m-d')) }}" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            @error('tanggal_selesai') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="semester_aktif" class="block text-sm font-medium text-gray-700 mb-1">Semester Aktif <span class="text-error">*</span></label>
                            <select name="semester_aktif" id="semester_aktif" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Pilih Semester --</option>
                                <option value="1" {{ old('semester_aktif', $tahunPelajaran->semester_aktif) == '1' ? 'selected' : '' }}>Semester 1 (Ganjil)</option>
                                <option value="2" {{ old('semester_aktif', $tahunPelajaran->semester_aktif) == '2' ? 'selected' : '' }}>Semester 2 (Genap)</option>
                            </select>
                            @error('semester_aktif') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="flex items-end pb-2">
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" name="is_aktif" value="1" {{ old('is_aktif', $tahunPelajaran->is_aktif) ? 'checked' : '' }} class="w-4 h-4 rounded-radius-sm border-gray-300 text-primary focus:ring-primary/30">
                                <span class="text-sm font-medium text-gray-700">Aktifkan tahun pelajaran ini</span>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <a href="{{ route('admin.tahun-pelajaran.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
                    <x-button type="submit" variant="primary" size="md">Simpan</x-button>
                </div>
            </x-card>
        </form>
    </div>
@endsection
