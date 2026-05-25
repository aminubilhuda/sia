@extends('layouts.admin')

@section('title', 'Edit Jadwal Pelajaran')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('admin.jadwal-pelajaran.update', $jadwalPelajaran) }}" method="POST">
            @csrf
            @method('PUT')
            <x-card title="Edit Jadwal Pelajaran" subtitle="Perbarui jadwal mengajar">
                <div class="grid grid-cols-1 gap-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="tahun_pelajaran_id" class="block text-sm font-medium text-gray-700 mb-1">Tahun Pelajaran <span class="text-error">*</span></label>
                            <select name="tahun_pelajaran_id" id="tahun_pelajaran_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Pilih Tahun Pelajaran --</option>
                                @foreach ($tahunPelajaran as $tp)
                                    <option value="{{ $tp->id }}" {{ old('tahun_pelajaran_id', $jadwalPelajaran->tahun_pelajaran_id) == $tp->id ? 'selected' : '' }}>{{ $tp->nama }}</option>
                                @endforeach
                            </select>
                            @error('tahun_pelajaran_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="semester" class="block text-sm font-medium text-gray-700 mb-1">Semester <span class="text-error">*</span></label>
                            <select name="semester" id="semester" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Pilih Semester --</option>
                                <option value="1" {{ old('semester', $jadwalPelajaran->semester) == '1' ? 'selected' : '' }}>Semester 1 (Ganjil)</option>
                                <option value="2" {{ old('semester', $jadwalPelajaran->semester) == '2' ? 'selected' : '' }}>Semester 2 (Genap)</option>
                            </select>
                            @error('semester') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="kelas_id" class="block text-sm font-medium text-gray-700 mb-1">Kelas <span class="text-error">*</span></label>
                            <select name="kelas_id" id="kelas_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Pilih Kelas --</option>
                                @foreach ($kelas as $k)
                                    <option value="{{ $k->id }}" {{ old('kelas_id', $jadwalPelajaran->kelas_id) == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                                @endforeach
                            </select>
                            @error('kelas_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="mata_pelajaran_id" class="block text-sm font-medium text-gray-700 mb-1">Mata Pelajaran <span class="text-error">*</span></label>
                            <select name="mata_pelajaran_id" id="mata_pelajaran_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Pilih Mapel --</option>
                                @foreach ($mataPelajaran as $mp)
                                    <option value="{{ $mp->id }}" {{ old('mata_pelajaran_id', $jadwalPelajaran->mata_pelajaran_id) == $mp->id ? 'selected' : '' }}>{{ $mp->nama }}</option>
                                @endforeach
                            </select>
                            @error('mata_pelajaran_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label for="pegawai_id" class="block text-sm font-medium text-gray-700 mb-1">Guru Pengampu <span class="text-error">*</span></label>
                        <select name="pegawai_id" id="pegawai_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Guru --</option>
                            @foreach ($pegawai as $p)
                                <option value="{{ $p->id }}" {{ old('pegawai_id', $jadwalPelajaran->pegawai_id) == $p->id ? 'selected' : '' }}>{{ $p->nama_lengkap }}</option>
                            @endforeach
                        </select>
                        @error('pegawai_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="hari" class="block text-sm font-medium text-gray-700 mb-1">Hari <span class="text-error">*</span></label>
                            <select name="hari" id="hari" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Pilih Hari --</option>
                                @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                                    <option value="{{ $hari }}" {{ old('hari', $jadwalPelajaran->hari) == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                                @endforeach
                            </select>
                            @error('hari') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="ruangan" class="block text-sm font-medium text-gray-700 mb-1">Ruangan</label>
                            <input type="text" name="ruangan" id="ruangan" value="{{ old('ruangan', $jadwalPelajaran->ruangan) }}" placeholder="contoh: R.101" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="jam_ke_mulai" class="block text-sm font-medium text-gray-700 mb-1">Jam Ke Mulai <span class="text-error">*</span></label>
                            <input type="number" name="jam_ke_mulai" id="jam_ke_mulai" value="{{ old('jam_ke_mulai', $jadwalPelajaran->jam_ke_mulai) }}" min="1" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            @error('jam_ke_mulai') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="jam_ke_selesai" class="block text-sm font-medium text-gray-700 mb-1">Jam Ke Selesai <span class="text-error">*</span></label>
                            <input type="number" name="jam_ke_selesai" id="jam_ke_selesai" value="{{ old('jam_ke_selesai', $jadwalPelajaran->jam_ke_selesai) }}" min="1" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            @error('jam_ke_selesai') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <a href="{{ route('admin.jadwal-pelajaran.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
                    <x-button type="submit" variant="primary" size="md">Simpan</x-button>
                </div>
            </x-card>
        </form>
    </div>
@endsection
