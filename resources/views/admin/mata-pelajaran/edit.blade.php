@extends('layouts.admin')

@section('title', 'Edit Mata Pelajaran')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('admin.mata-pelajaran.update', $mataPelajaran) }}" method="POST">
            @csrf
            @method('PUT')
            <x-card title="Edit Mata Pelajaran" subtitle="Perbarui data mata pelajaran">
                <div class="grid grid-cols-1 gap-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="kode" class="block text-sm font-medium text-gray-700 mb-1">Kode <span class="text-error">*</span></label>
                            <input type="text" name="kode" id="kode" value="{{ old('kode', $mataPelajaran->kode) }}" placeholder="contoh: MTK-WAJIB" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            @error('kode') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Mata Pelajaran <span class="text-error">*</span></label>
                            <input type="text" name="nama" id="nama" value="{{ old('nama', $mataPelajaran->nama) }}" placeholder="contoh: Matematika Wajib" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            @error('nama') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="kurikulum_id" class="block text-sm font-medium text-gray-700 mb-1">Kurikulum <span class="text-error">*</span></label>
                            <select name="kurikulum_id" id="kurikulum_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Pilih Kurikulum --</option>
                                @foreach ($kurikulums as $k)
                                    <option value="{{ $k->id }}" {{ old('kurikulum_id', $mataPelajaran->kurikulum_id) == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                                @endforeach
                            </select>
                            @error('kurikulum_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="kelompok" class="block text-sm font-medium text-gray-700 mb-1">Kelompok <span class="text-error">*</span></label>
                            <select name="kelompok" id="kelompok" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Pilih Kelompok --</option>
                                <option value="A" {{ old('kelompok', $mataPelajaran->kelompok) == 'A' ? 'selected' : '' }}>A (Wajib)</option>
                                <option value="B" {{ old('kelompok', $mataPelajaran->kelompok) == 'B' ? 'selected' : '' }}>B (Umum)</option>
                                <option value="C" {{ old('kelompok', $mataPelajaran->kelompok) == 'C' ? 'selected' : '' }}>C (Peminatan)</option>
                                <option value="Muatan Lokal" {{ old('kelompok', $mataPelajaran->kelompok) == 'Muatan Lokal' ? 'selected' : '' }}>Muatan Lokal</option>
                                <option value="Ekstra" {{ old('kelompok', $mataPelajaran->kelompok) == 'Ekstra' ? 'selected' : '' }}>Ekstrakurikuler</option>
                            </select>
                            @error('kelompok') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="tingkat" class="block text-sm font-medium text-gray-700 mb-1">Tingkat <span class="text-error">*</span></label>
                            <select name="tingkat" id="tingkat" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Pilih Tingkat --</option>
                                @for ($i = 7; $i <= 12; $i++)
                                    <option value="{{ $i }}" {{ old('tingkat', $mataPelajaran->tingkat) == $i ? 'selected' : '' }}>Kelas {{ $i }}</option>
                                @endfor
                            </select>
                            @error('tingkat') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="jurusan_id" class="block text-sm font-medium text-gray-700 mb-1">Jurusan</label>
                            <select name="jurusan_id" id="jurusan_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Semua Jurusan --</option>
                                @foreach ($jurusans as $j)
                                    <option value="{{ $j->id }}" {{ old('jurusan_id', $mataPelajaran->jurusan_id) == $j->id ? 'selected' : '' }}>{{ $j->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="jam_per_minggu" class="block text-sm font-medium text-gray-700 mb-1">Jam per Minggu <span class="text-error">*</span></label>
                            <input type="number" name="jam_per_minggu" id="jam_per_minggu" value="{{ old('jam_per_minggu', $mataPelajaran->jam_per_minggu) }}" min="1" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            @error('jam_per_minggu') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="kkm" class="block text-sm font-medium text-gray-700 mb-1">KKM</label>
                            <input type="number" name="kkm" id="kkm" value="{{ old('kkm', $mataPelajaran->kkm) }}" min="0" max="100" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        </div>
                    </div>
                    <div>
                        <label for="capaian_pembelajaran" class="block text-sm font-medium text-gray-700 mb-1">Capaian Pembelajaran</label>
                        <textarea name="capaian_pembelajaran" id="capaian_pembelajaran" rows="4" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">{{ old('capaian_pembelajaran', $mataPelajaran->capaian_pembelajaran) }}</textarea>
                    </div>
                    <div>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $mataPelajaran->is_active) ? 'checked' : '' }} class="w-4 h-4 rounded-radius-sm border-gray-300 text-primary focus:ring-primary/30">
                            <span class="text-sm font-medium text-gray-700">Aktifkan mata pelajaran ini</span>
                        </label>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <a href="{{ route('admin.mata-pelajaran.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
                    <x-button type="submit" variant="primary" size="md">Simpan</x-button>
                </div>
            </x-card>
        </form>
    </div>
@endsection
