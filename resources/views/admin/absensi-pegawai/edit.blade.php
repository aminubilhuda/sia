@extends('layouts.admin')

@section('title', 'Edit Absensi Pegawai')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('admin.absensi-pegawai.update', $absensiPegawai) }}" method="POST">
            @csrf
            @method('PUT')
            <x-card title="Edit Absensi Pegawai" subtitle="Perbarui data absensi pegawai">
                <div class="grid grid-cols-1 gap-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="pegawai_id" class="block text-sm font-medium text-gray-700 mb-1">Pegawai <span class="text-error">*</span></label>
                            <select name="pegawai_id" id="pegawai_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Pilih Pegawai --</option>
                                @foreach ($pegawai as $p)
                                    <option value="{{ $p->id }}" {{ old('pegawai_id', $absensiPegawai->pegawai_id) == $p->id ? 'selected' : '' }}>{{ $p->nama_lengkap }}</option>
                                @endforeach
                            </select>
                            @error('pegawai_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-1">Tanggal <span class="text-error">*</span></label>
                            <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', $absensiPegawai->tanggal?->format('Y-m-d')) }}" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            @error('tanggal') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="jam_masuk" class="block text-sm font-medium text-gray-700 mb-1">Jam Masuk <span class="text-error">*</span></label>
                            <input type="time" name="jam_masuk" id="jam_masuk" value="{{ old('jam_masuk', $absensiPegawai->jam_masuk ? \Carbon\Carbon::parse($absensiPegawai->jam_masuk)->format('H:i') : '') }}" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            @error('jam_masuk') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="jam_keluar" class="block text-sm font-medium text-gray-700 mb-1">Jam Keluar</label>
                            <input type="time" name="jam_keluar" id="jam_keluar" value="{{ old('jam_keluar', $absensiPegawai->jam_keluar ? \Carbon\Carbon::parse($absensiPegawai->jam_keluar)->format('H:i') : '') }}" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            @error('jam_keluar') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-error">*</span></label>
                            <select name="status" id="status" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                                <option value="">-- Pilih Status --</option>
                                <option value="Hadir" {{ old('status', $absensiPegawai->status) == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                                <option value="Sakit" {{ old('status', $absensiPegawai->status) == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                                <option value="Izin" {{ old('status', $absensiPegawai->status) == 'Izin' ? 'selected' : '' }}>Izin</option>
                                <option value="Cuti" {{ old('status', $absensiPegawai->status) == 'Cuti' ? 'selected' : '' }}>Cuti</option>
                                <option value="Alpa" {{ old('status', $absensiPegawai->status) == 'Alpa' ? 'selected' : '' }}>Alpa</option>
                            </select>
                            @error('status') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="keterlambatan" class="block text-sm font-medium text-gray-700 mb-1">Keterlambatan (menit)</label>
                            <input type="number" name="keterlambatan" id="keterlambatan" value="{{ old('keterlambatan', $absensiPegawai->keterlambatan) }}" min="0" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            @error('keterlambatan') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" rows="3" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">{{ old('keterangan', $absensiPegawai->keterangan) }}</textarea>
                        @error('keterangan') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <a href="{{ route('admin.absensi-pegawai.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
                    <x-button type="submit" variant="primary" size="md">Simpan</x-button>
                </div>
            </x-card>
        </form>
    </div>
@endsection
