@extends('layouts.admin')

@section('title', 'Edit Nilai')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('admin.nilai.update', $nilai) }}" method="POST">
            @csrf
            @method('PUT')
            <x-card title="Edit Nilai" subtitle="Perbarui data nilai siswa">
                <div class="grid grid-cols-1 gap-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="siswa_id" class="block text-sm font-medium text-gray-700 mb-1">Siswa <span class="text-error">*</span></label>
                            <select name="siswa_id" id="siswa_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Pilih Siswa --</option>
                                @foreach ($siswa as $s)
                                    <option value="{{ $s->id }}" {{ old('siswa_id', $nilai->siswa_id) == $s->id ? 'selected' : '' }}>{{ $s->nama_lengkap }}</option>
                                @endforeach
                            </select>
                            @error('siswa_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="mata_pelajaran_id" class="block text-sm font-medium text-gray-700 mb-1">Mata Pelajaran <span class="text-error">*</span></label>
                            <select name="mata_pelajaran_id" id="mata_pelajaran_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Pilih Mapel --</option>
                                @foreach ($mataPelajarans as $mp)
                                    <option value="{{ $mp->id }}" {{ old('mata_pelajaran_id', $nilai->mata_pelajaran_id) == $mp->id ? 'selected' : '' }}>{{ $mp->nama }}</option>
                                @endforeach
                            </select>
                            @error('mata_pelajaran_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="kelas_id" class="block text-sm font-medium text-gray-700 mb-1">Kelas <span class="text-error">*</span></label>
                            <select name="kelas_id" id="kelas_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Pilih Kelas --</option>
                                @foreach ($kelas as $k)
                                    <option value="{{ $k->id }}" {{ old('kelas_id', $nilai->kelas_id) == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                                @endforeach
                            </select>
                            @error('kelas_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="tahun_pelajaran_id" class="block text-sm font-medium text-gray-700 mb-1">Tahun Pelajaran <span class="text-error">*</span></label>
                            <select name="tahun_pelajaran_id" id="tahun_pelajaran_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Pilih Tahun Pelajaran --</option>
                                @foreach ($tahunPelajarans as $tp)
                                    <option value="{{ $tp->id }}" {{ old('tahun_pelajaran_id', $nilai->tahun_pelajaran_id) == $tp->id ? 'selected' : '' }}>{{ $tp->nama }}</option>
                                @endforeach
                            </select>
                            @error('tahun_pelajaran_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label for="semester" class="block text-sm font-medium text-gray-700 mb-1">Semester <span class="text-error">*</span></label>
                        <select name="semester" id="semester" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Semester --</option>
                            <option value="1" {{ old('semester', $nilai->semester) == '1' ? 'selected' : '' }}>Semester 1 (Ganjil)</option>
                            <option value="2" {{ old('semester', $nilai->semester) == '2' ? 'selected' : '' }}>Semester 2 (Genap)</option>
                        </select>
                        @error('semester') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="komponen" class="block text-sm font-medium text-gray-700 mb-1">Komponen <span class="text-error">*</span></label>
                            <input type="text" name="komponen" id="komponen" value="{{ old('komponen', $nilai->komponen) }}" placeholder="contoh: Tugas 1, UTS, UAS" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            @error('komponen') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="nilai" class="block text-sm font-medium text-gray-700 mb-1">Nilai <span class="text-error">*</span></label>
                            <input type="number" name="nilai" id="nilai" value="{{ old('nilai', $nilai->nilai) }}" min="0" max="100" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            @error('nilai') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="bobot" class="block text-sm font-medium text-gray-700 mb-1">Bobot</label>
                            <input type="number" name="bobot" id="bobot" value="{{ old('bobot', $nilai->bobot) }}" min="0" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            @error('bobot') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" rows="3" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">{{ old('keterangan', $nilai->keterangan) }}</textarea>
                        @error('keterangan') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <a href="{{ route('admin.nilai.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
                    <x-button type="submit" variant="primary" size="md">Simpan</x-button>
                </div>
            </x-card>
        </form>
    </div>
@endsection
