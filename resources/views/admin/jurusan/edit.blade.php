@extends('layouts.admin')

@section('title', 'Edit Jurusan')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('admin.jurusan.update', $jurusan) }}" method="POST">
            @csrf
            @method('PUT')
            <x-card title="Edit Jurusan" subtitle="Perbarui data jurusan">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="kode" class="block text-sm font-medium text-gray-700 mb-1">Kode <span class="text-error">*</span></label>
                        <input type="text" name="kode" id="kode" value="{{ old('kode', $jurusan->kode) }}" placeholder="contoh: IPA" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('kode') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama <span class="text-error">*</span></label>
                        <input type="text" name="nama" id="nama" value="{{ old('nama', $jurusan->nama) }}" placeholder="contoh: Ilmu Pengetahuan Alam" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('nama') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                        <textarea name="deskripsi" id="deskripsi" rows="3" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">{{ old('deskripsi', $jurusan->deskripsi) }}</textarea>
                    </div>
                    <div class="md:col-span-2">
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $jurusan->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-primary focus:ring-primary/30">
                            <span class="text-sm font-medium text-gray-700">Aktif</span>
                        </label>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <a href="{{ route('admin.jurusan.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
                    <x-button type="submit" variant="primary" size="md">Simpan</x-button>
                </div>
            </x-card>
        </form>
    </div>
@endsection
