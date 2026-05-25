@extends('layouts.admin')

@section('title', 'Edit Rapor')

@section('content')
    <div class="max-w-4xl mx-auto">
        <form action="{{ route('admin.rapor.update', $rapor) }}" method="POST">
            @csrf
            @method('PUT')
            <x-card title="Edit Rapor" subtitle="Perbarui data rapor siswa">
                <div class="grid grid-cols-1 gap-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="siswa_id" class="block text-sm font-medium text-gray-700 mb-1">Siswa <span class="text-error">*</span></label>
                            <select name="siswa_id" id="siswa_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Pilih Siswa --</option>
                                @foreach ($siswa as $s)
                                    <option value="{{ $s->id }}" {{ old('siswa_id', $rapor->siswa_id) == $s->id ? 'selected' : '' }}>{{ $s->nama_lengkap }} ({{ $s->nis ?? '-' }})</option>
                                @endforeach
                            </select>
                            @error('siswa_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="kelas_id" class="block text-sm font-medium text-gray-700 mb-1">Kelas <span class="text-error">*</span></label>
                            <select name="kelas_id" id="kelas_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Pilih Kelas --</option>
                                @foreach ($kelas as $k)
                                    <option value="{{ $k->id }}" {{ old('kelas_id', $rapor->kelas_id) == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                                @endforeach
                            </select>
                            @error('kelas_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="tahun_pelajaran_id" class="block text-sm font-medium text-gray-700 mb-1">Tahun Pelajaran <span class="text-error">*</span></label>
                            <select name="tahun_pelajaran_id" id="tahun_pelajaran_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Pilih Tahun Pelajaran --</option>
                                @foreach ($tahunPelajarans as $tp)
                                    <option value="{{ $tp->id }}" {{ old('tahun_pelajaran_id', $rapor->tahun_pelajaran_id) == $tp->id ? 'selected' : '' }}>{{ $tp->nama }}</option>
                                @endforeach
                            </select>
                            @error('tahun_pelajaran_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="semester" class="block text-sm font-medium text-gray-700 mb-1">Semester <span class="text-error">*</span></label>
                            <select name="semester" id="semester" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Pilih Semester --</option>
                                <option value="1" {{ old('semester', $rapor->semester) == '1' ? 'selected' : '' }}>Semester 1 (Ganjil)</option>
                                <option value="2" {{ old('semester', $rapor->semester) == '2' ? 'selected' : '' }}>Semester 2 (Genap)</option>
                            </select>
                            @error('semester') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="template_rapor_id" class="block text-sm font-medium text-gray-700 mb-1">Template Rapor <span class="text-error">*</span></label>
                            <select name="template_rapor_id" id="template_rapor_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Pilih Template --</option>
                                @foreach ($templateRapor as $tr)
                                    <option value="{{ $tr->id }}" {{ old('template_rapor_id', $rapor->template_rapor_id) == $tr->id ? 'selected' : '' }}>{{ $tr->nama }} ({{ $tr->jenjang }} | Tipe {{ $tr->tipe }})</option>
                                @endforeach
                            </select>
                            @error('template_rapor_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100">
                        <h4 class="text-sm font-semibold text-gray-700 mb-3">Data Kehadiran</h4>
                        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                            <div>
                                <label for="total_hadir" class="block text-sm font-medium text-gray-700 mb-1">Total Hadir</label>
                                <input type="number" name="total_hadir" id="total_hadir" value="{{ old('total_hadir', $rapor->total_hadir) }}" min="0" placeholder="0" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                @error('total_hadir') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="total_sakit" class="block text-sm font-medium text-gray-700 mb-1">Total Sakit</label>
                                <input type="number" name="total_sakit" id="total_sakit" value="{{ old('total_sakit', $rapor->total_sakit) }}" min="0" placeholder="0" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                @error('total_sakit') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="total_izin" class="block text-sm font-medium text-gray-700 mb-1">Total Izin</label>
                                <input type="number" name="total_izin" id="total_izin" value="{{ old('total_izin', $rapor->total_izin) }}" min="0" placeholder="0" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                @error('total_izin') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="total_alpa" class="block text-sm font-medium text-gray-700 mb-1">Total Alpa</label>
                                <input type="number" name="total_alpa" id="total_alpa" value="{{ old('total_alpa', $rapor->total_alpa) }}" min="0" placeholder="0" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                @error('total_alpa') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="total_hari_efektif" class="block text-sm font-medium text-gray-700 mb-1">Hari Efektif</label>
                                <input type="number" name="total_hari_efektif" id="total_hari_efektif" value="{{ old('total_hari_efektif', $rapor->total_hari_efektif) }}" min="0" placeholder="0" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                @error('total_hari_efektif') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100">
                        <div>
                            <label for="catatan_wali_kelas" class="block text-sm font-medium text-gray-700 mb-1">Catatan Wali Kelas</label>
                            <textarea name="catatan_wali_kelas" id="catatan_wali_kelas" rows="3" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all" placeholder="Tulis catatan wali kelas...">{{ old('catatan_wali_kelas', $rapor->catatan_wali_kelas) }}</textarea>
                            @error('catatan_wali_kelas') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100">
                        <div>
                            <label for="prestasi" class="block text-sm font-medium text-gray-700 mb-1">Prestasi</label>
                            <textarea name="prestasi" id="prestasi" rows="3" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all" placeholder="Tulis prestasi siswa...">{{ old('prestasi', $rapor->prestasi) }}</textarea>
                            @error('prestasi') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <a href="{{ route('admin.rapor.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
                    <x-button type="submit" variant="primary" size="md">Simpan</x-button>
                </div>
            </x-card>
        </form>
    </div>
@endsection
