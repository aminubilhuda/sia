@extends('layouts.admin')

@section('title', 'Edit Rekap Nilai')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('admin.rekap-nilai.update', $rekapNilai) }}" method="POST">
            @csrf
            @method('PUT')
            <x-card title="Edit Rekap Nilai" subtitle="Perbarui data rekap nilai siswa">
                <div class="grid grid-cols-1 gap-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="siswa_id" class="block text-sm font-medium text-gray-700 mb-1">Siswa <span class="text-error">*</span></label>
                            <select name="siswa_id" id="siswa_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Pilih Siswa --</option>
                                @foreach ($siswa as $s)
                                    <option value="{{ $s->id }}" {{ old('siswa_id', $rekapNilai->siswa_id) == $s->id ? 'selected' : '' }}>{{ $s->nama_lengkap }}</option>
                                @endforeach
                            </select>
                            @error('siswa_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="mata_pelajaran_id" class="block text-sm font-medium text-gray-700 mb-1">Mata Pelajaran <span class="text-error">*</span></label>
                            <select name="mata_pelajaran_id" id="mata_pelajaran_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Pilih Mapel --</option>
                                @foreach ($mataPelajarans as $mp)
                                    <option value="{{ $mp->id }}" {{ old('mata_pelajaran_id', $rekapNilai->mata_pelajaran_id) == $mp->id ? 'selected' : '' }}>{{ $mp->nama }}</option>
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
                                    <option value="{{ $k->id }}" {{ old('kelas_id', $rekapNilai->kelas_id) == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                                @endforeach
                            </select>
                            @error('kelas_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="tahun_pelajaran_id" class="block text-sm font-medium text-gray-700 mb-1">Tahun Pelajaran <span class="text-error">*</span></label>
                            <select name="tahun_pelajaran_id" id="tahun_pelajaran_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Pilih Tahun Pelajaran --</option>
                                @foreach ($tahunPelajarans as $tp)
                                    <option value="{{ $tp->id }}" {{ old('tahun_pelajaran_id', $rekapNilai->tahun_pelajaran_id) == $tp->id ? 'selected' : '' }}>{{ $tp->nama }}</option>
                                @endforeach
                            </select>
                            @error('tahun_pelajaran_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label for="semester" class="block text-sm font-medium text-gray-700 mb-1">Semester <span class="text-error">*</span></label>
                        <select name="semester" id="semester" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Semester --</option>
                            <option value="1" {{ old('semester', $rekapNilai->semester) == '1' ? 'selected' : '' }}>Semester 1 (Ganjil)</option>
                            <option value="2" {{ old('semester', $rekapNilai->semester) == '2' ? 'selected' : '' }}>Semester 2 (Genap)</option>
                        </select>
                        @error('semester') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="nilai_pengetahuan" class="block text-sm font-medium text-gray-700 mb-1">Nilai Pengetahuan</label>
                            <input type="number" name="nilai_pengetahuan" id="nilai_pengetahuan" value="{{ old('nilai_pengetahuan', $rekapNilai->nilai_pengetahuan) }}" min="0" max="100" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            @error('nilai_pengetahuan') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="nilai_keterampilan" class="block text-sm font-medium text-gray-700 mb-1">Nilai Keterampilan</label>
                            <input type="number" name="nilai_keterampilan" id="nilai_keterampilan" value="{{ old('nilai_keterampilan', $rekapNilai->nilai_keterampilan) }}" min="0" max="100" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            @error('nilai_keterampilan') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="nilai_sikap_spiritual" class="block text-sm font-medium text-gray-700 mb-1">Nilai Sikap Spiritual</label>
                            <input type="number" name="nilai_sikap_spiritual" id="nilai_sikap_spiritual" value="{{ old('nilai_sikap_spiritual', $rekapNilai->nilai_sikap_spiritual) }}" min="0" max="100" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            @error('nilai_sikap_spiritual') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="nilai_sikap_sosial" class="block text-sm font-medium text-gray-700 mb-1">Nilai Sikap Sosial</label>
                            <input type="number" name="nilai_sikap_sosial" id="nilai_sikap_sosial" value="{{ old('nilai_sikap_sosial', $rekapNilai->nilai_sikap_sosial) }}" min="0" max="100" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            @error('nilai_sikap_sosial') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="nilai_akhir" class="block text-sm font-medium text-gray-700 mb-1">Nilai Akhir</label>
                            <input type="number" name="nilai_akhir" id="nilai_akhir" value="{{ old('nilai_akhir', $rekapNilai->nilai_akhir) }}" min="0" max="100" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            @error('nilai_akhir') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="predikat" class="block text-sm font-medium text-gray-700 mb-1">Predikat</label>
                            <input type="text" name="predikat" id="predikat" value="{{ old('predikat', $rekapNilai->predikat) }}" placeholder="contoh: A, B, C" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            @error('predikat') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                        <textarea name="deskripsi" id="deskripsi" rows="3" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">{{ old('deskripsi', $rekapNilai->deskripsi) }}</textarea>
                        @error('deskripsi') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="flex items-center gap-3">
                            <input type="checkbox" name="tuntas" id="tuntas" value="1" {{ old('tuntas', $rekapNilai->tuntas) ? 'checked' : '' }} class="w-4 h-4 rounded-radius-sm border-gray-300 text-primary focus:ring-primary/30">
                            <span class="text-sm font-medium text-gray-700">Tuntas</span>
                        </label>
                        @error('tuntas') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <a href="{{ route('admin.rekap-nilai.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
                    <x-button type="submit" variant="primary" size="md">Simpan</x-button>
                </div>
            </x-card>
        </form>
    </div>
@endsection
