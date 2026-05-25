@extends('layouts.admin')

@section('title', 'Edit Penugasan Ekstrakurikuler')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('admin.siswa-ekskul.update', $siswaEkskul) }}" method="POST">
            @csrf
            @method('PUT')
            <x-card title="Edit Penugasan Ekstrakurikuler" subtitle="Perbarui penugasan siswa">
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label for="siswa_id" class="block text-sm font-medium text-gray-700 mb-1">Siswa <span class="text-error">*</span></label>
                        <select name="siswa_id" id="siswa_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Siswa --</option>
                            @foreach ($siswa as $s)
                                <option value="{{ $s->id }}" {{ old('siswa_id', $siswaEkskul->siswa_id) == $s->id ? 'selected' : '' }}>{{ $s->nama_lengkap }} ({{ $s->nisn }})</option>
                            @endforeach
                        </select>
                        @error('siswa_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="ekstrakurikuler_id" class="block text-sm font-medium text-gray-700 mb-1">Ekstrakurikuler <span class="text-error">*</span></label>
                        <select name="ekstrakurikuler_id" id="ekstrakurikuler_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Ekstrakurikuler --</option>
                            @foreach ($ekstrakurikuler as $e)
                                <option value="{{ $e->id }}" {{ old('ekstrakurikuler_id', $siswaEkskul->ekstrakurikuler_id) == $e->id ? 'selected' : '' }}>{{ $e->nama }}</option>
                            @endforeach
                        </select>
                        @error('ekstrakurikuler_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="tahun_pelajaran_id" class="block text-sm font-medium text-gray-700 mb-1">Tahun Pelajaran <span class="text-error">*</span></label>
                        <select name="tahun_pelajaran_id" id="tahun_pelajaran_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Tahun Pelajaran --</option>
                            @foreach ($tahunPelajaran as $tp)
                                <option value="{{ $tp->id }}" {{ old('tahun_pelajaran_id', $siswaEkskul->tahun_pelajaran_id) == $tp->id ? 'selected' : '' }}>{{ $tp->nama }}</option>
                            @endforeach
                        </select>
                        @error('tahun_pelajaran_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="semester" class="block text-sm font-medium text-gray-700 mb-1">Semester <span class="text-error">*</span></label>
                        <select name="semester" id="semester" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Semester --</option>
                            <option value="1" {{ old('semester', $siswaEkskul->semester) == '1' ? 'selected' : '' }}>Semester 1 (Ganjil)</option>
                            <option value="2" {{ old('semester', $siswaEkskul->semester) == '2' ? 'selected' : '' }}>Semester 2 (Genap)</option>
                        </select>
                        @error('semester') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="nilai" class="block text-sm font-medium text-gray-700 mb-1">Nilai</label>
                        <input type="text" name="nilai" id="nilai" value="{{ old('nilai', $siswaEkskul->nilai) }}" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                    </div>
                    <div>
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                        <textarea name="deskripsi" id="deskripsi" rows="3" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">{{ old('deskripsi', $siswaEkskul->deskripsi) }}</textarea>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <a href="{{ route('admin.siswa-ekskul.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
                    <x-button type="submit" variant="primary" size="md">Simpan</x-button>
                </div>
            </x-card>
        </form>
    </div>
@endsection
