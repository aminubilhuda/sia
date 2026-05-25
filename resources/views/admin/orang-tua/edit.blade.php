@extends('layouts.admin')

@section('title', 'Edit Orang Tua / Wali')

@section('content')
    <div class="max-w-3xl mx-auto">
        <form action="{{ route('admin.orang-tua.update', $orangTua) }}" method="POST">
            @csrf
            @method('PUT')
            <x-card title="Edit Orang Tua / Wali" subtitle="Perbarui data orang tua atau wali">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="siswa_id" class="block text-sm font-medium text-gray-700 mb-1">Siswa <span class="text-error">*</span></label>
                        <select name="siswa_id" id="siswa_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Siswa --</option>
                            @foreach ($siswa as $s)
                                <option value="{{ $s->id }}" {{ old('siswa_id', $orangTua->siswa_id) == $s->id ? 'selected' : '' }}>{{ $s->nama_lengkap }} ({{ $s->nisn }})</option>
                            @endforeach
                        </select>
                        @error('siswa_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="hubungan" class="block text-sm font-medium text-gray-700 mb-1">Hubungan <span class="text-error">*</span></label>
                        <select name="hubungan" id="hubungan" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Hubungan --</option>
                            <option value="Ayah" {{ old('hubungan', $orangTua->hubungan) == 'Ayah' ? 'selected' : '' }}>Ayah</option>
                            <option value="Ibu" {{ old('hubungan', $orangTua->hubungan) == 'Ibu' ? 'selected' : '' }}>Ibu</option>
                            <option value="Wali" {{ old('hubungan', $orangTua->hubungan) == 'Wali' ? 'selected' : '' }}>Wali</option>
                        </select>
                        @error('hubungan') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="nama_lengkap" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-error">*</span></label>
                        <input type="text" name="nama_lengkap" id="nama_lengkap" value="{{ old('nama_lengkap', $orangTua->nama_lengkap) }}" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('nama_lengkap') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="nik" class="block text-sm font-medium text-gray-700 mb-1">NIK</label>
                        <input type="text" name="nik" id="nik" value="{{ old('nik', $orangTua->nik) }}" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                    </div>
                    <div>
                        <label for="tempat_lahir" class="block text-sm font-medium text-gray-700 mb-1">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" id="tempat_lahir" value="{{ old('tempat_lahir', $orangTua->tempat_lahir) }}" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                    </div>
                    <div>
                        <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="{{ old('tanggal_lahir', $orangTua->tanggal_lahir?->format('Y-m-d')) }}" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                    </div>
                    <div>
                        <label for="pendidikan" class="block text-sm font-medium text-gray-700 mb-1">Pendidikan</label>
                        <select name="pendidikan" id="pendidikan" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Pendidikan --</option>
                            <option value="SD" {{ old('pendidikan', $orangTua->pendidikan) == 'SD' ? 'selected' : '' }}>SD</option>
                            <option value="SMP" {{ old('pendidikan', $orangTua->pendidikan) == 'SMP' ? 'selected' : '' }}>SMP</option>
                            <option value="SMA" {{ old('pendidikan', $orangTua->pendidikan) == 'SMA' ? 'selected' : '' }}>SMA</option>
                            <option value="D3" {{ old('pendidikan', $orangTua->pendidikan) == 'D3' ? 'selected' : '' }}>D3</option>
                            <option value="S1" {{ old('pendidikan', $orangTua->pendidikan) == 'S1' ? 'selected' : '' }}>S1</option>
                            <option value="S2" {{ old('pendidikan', $orangTua->pendidikan) == 'S2' ? 'selected' : '' }}>S2</option>
                            <option value="S3" {{ old('pendidikan', $orangTua->pendidikan) == 'S3' ? 'selected' : '' }}>S3</option>
                        </select>
                    </div>
                    <div>
                        <label for="pekerjaan" class="block text-sm font-medium text-gray-700 mb-1">Pekerjaan</label>
                        <input type="text" name="pekerjaan" id="pekerjaan" value="{{ old('pekerjaan', $orangTua->pekerjaan) }}" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                    </div>
                    <div>
                        <label for="penghasilan" class="block text-sm font-medium text-gray-700 mb-1">Penghasilan</label>
                        <input type="text" name="penghasilan" id="penghasilan" value="{{ old('penghasilan', $orangTua->penghasilan) }}" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                    </div>
                    <div class="md:col-span-2">
                        <label for="user_id" class="block text-sm font-medium text-gray-700 mb-1">Akun User (Opsional)</label>
                        <select name="user_id" id="user_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Tanpa Akun --</option>
                            @foreach ($users as $u)
                                <option value="{{ $u->id }}" {{ old('user_id', $orangTua->user_id) == $u->id ? 'selected' : '' }}>{{ $u->name }} ({{ $u->email }})</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-500">Pilih akun user yang sudah memiliki role orang tua.</p>
                        @error('user_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="telepon" class="block text-sm font-medium text-gray-700 mb-1">Telepon <span class="text-error">*</span></label>
                        <input type="text" name="telepon" id="telepon" value="{{ old('telepon', $orangTua->telepon) }}" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('telepon') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $orangTua->email) }}" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                    </div>
                    <div class="md:col-span-2">
                        <label for="alamat" class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                        <textarea name="alamat" id="alamat" rows="3" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">{{ old('alamat', $orangTua->alamat) }}</textarea>
                    </div>
                    <div class="md:col-span-2">
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="is_wali_utama" id="is_wali_utama" value="1" {{ old('is_wali_utama', $orangTua->is_wali_utama) ? 'checked' : '' }} class="rounded border-gray-300 text-primary focus:ring-primary/30">
                            <span class="text-sm font-medium text-gray-700">Wali Utama</span>
                        </label>
                        <p class="mt-1 text-xs text-gray-500">Centang jika ini adalah wali utama siswa.</p>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <a href="{{ route('admin.orang-tua.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
                    <x-button type="submit" variant="primary" size="md">Simpan</x-button>
                </div>
            </x-card>
        </form>
    </div>
@endsection
