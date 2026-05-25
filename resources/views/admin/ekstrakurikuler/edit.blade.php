@extends('layouts.admin')

@section('title', 'Edit Ekstrakurikuler')

@section('content')
    <div class="max-w-3xl mx-auto">
        <form action="{{ route('admin.ekstrakurikuler.update', $ekstrakurikuler) }}" method="POST">
            @csrf
            @method('PUT')
            <x-card title="Edit Ekstrakurikuler" subtitle="Perbarui data ekstrakurikuler">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Ekstrakurikuler <span class="text-error">*</span></label>
                        <input type="text" name="nama" id="nama" value="{{ old('nama', $ekstrakurikuler->nama) }}" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('nama') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="pembina_id" class="block text-sm font-medium text-gray-700 mb-1">Pembina <span class="text-error">*</span></label>
                        <select name="pembina_id" id="pembina_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Pembina --</option>
                            @foreach ($pegawai as $p)
                                <option value="{{ $p->id }}" {{ old('pembina_id', $ekstrakurikuler->pembina_id) == $p->id ? 'selected' : '' }}>{{ $p->nama_lengkap }}</option>
                            @endforeach
                        </select>
                        @error('pembina_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                        <textarea name="deskripsi" id="deskripsi" rows="3" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">{{ old('deskripsi', $ekstrakurikuler->deskripsi) }}</textarea>
                    </div>
                    <div>
                        <label for="hari" class="block text-sm font-medium text-gray-700 mb-1">Hari <span class="text-error">*</span></label>
                        <select name="hari" id="hari" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Hari --</option>
                            @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $h)
                                <option value="{{ $h }}" {{ old('hari', $ekstrakurikuler->hari) == $h ? 'selected' : '' }}>{{ $h }}</option>
                            @endforeach
                        </select>
                        @error('hari') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div></div>
                    <div>
                        <label for="jam_mulai" class="block text-sm font-medium text-gray-700 mb-1">Jam Mulai <span class="text-error">*</span></label>
                        <input type="time" name="jam_mulai" id="jam_mulai" value="{{ old('jam_mulai', $ekstrakurikuler->jam_mulai ? \Carbon\Carbon::parse($ekstrakurikuler->jam_mulai)->format('H:i') : '') }}" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('jam_mulai') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="jam_selesai" class="block text-sm font-medium text-gray-700 mb-1">Jam Selesai <span class="text-error">*</span></label>
                        <input type="time" name="jam_selesai" id="jam_selesai" value="{{ old('jam_selesai', $ekstrakurikuler->jam_selesai ? \Carbon\Carbon::parse($ekstrakurikuler->jam_selesai)->format('H:i') : '') }}" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('jam_selesai') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="tempat" class="block text-sm font-medium text-gray-700 mb-1">Tempat</label>
                        <input type="text" name="tempat" id="tempat" value="{{ old('tempat', $ekstrakurikuler->tempat) }}" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                    </div>
                    <div>
                        <label for="kuota" class="block text-sm font-medium text-gray-700 mb-1">Kuota <span class="text-error">*</span></label>
                        <input type="number" name="kuota" id="kuota" value="{{ old('kuota', $ekstrakurikuler->kuota) }}" min="1" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('kuota') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $ekstrakurikuler->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-primary focus:ring-primary/30">
                            <span class="text-sm font-medium text-gray-700">Aktif</span>
                        </label>
                        <p class="mt-1 text-xs text-gray-500">Nonaktifkan jika ekstrakurikuler tidak berjalan.</p>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <a href="{{ route('admin.ekstrakurikuler.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
                    <x-button type="submit" variant="primary" size="md">Simpan</x-button>
                </div>
            </x-card>
        </form>
    </div>
@endsection
