@extends('layouts.admin')

@section('title', 'Edit Pengguna')

@section('content')
    <div class="max-w-2xl mx-auto">
        <form action="{{ route('admin.users.update', $user) }}" method="POST" x-data="{ role: '{{ old('role', $user->getRoleNames()->first()) }}' }">
            @csrf
            @method('PUT')
            <x-card title="Edit Pengguna" subtitle="Perbarui data pengguna">
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-error">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('name') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-error">*</span></label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('email') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                            <input type="password" name="password" id="password" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all" placeholder="Kosongkan jika tidak diubah">
                            @error('password') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all" placeholder="Kosongkan jika tidak diubah">
                        </div>
                    </div>
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Role <span class="text-error">*</span></label>
                        <select name="role" id="role" x-model="role" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="">-- Pilih Role --</option>
                            @foreach ($roles as $id => $roleName)
                                <option value="{{ $roleName }}" {{ old('role', $user->getRoleNames()->first()) == $roleName ? 'selected' : '' }}>{{ $roleName }}</option>
                            @endforeach
                        </select>
                        @error('role') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div x-show="role === 'orang_tua'" x-cloak>
                        <label for="siswa_ids" class="block text-sm font-medium text-gray-700 mb-1">Hubungkan dengan Siswa</label>
                        <select name="siswa_ids[]" id="siswa_ids" multiple class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all min-h-[120px]">
                            @foreach ($siswa as $s)
                                <option value="{{ $s->id }}" {{ in_array($s->id, old('siswa_ids', $linkedSiswaIds)) ? 'selected' : '' }}>{{ $s->nama_lengkap }} ({{ $s->nisn ?? $s->nis }}) — {{ $s->kelas?->nama_kelas ?? '-' }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-500">Gunakan Ctrl+Click (Windows) atau Cmd+Click (Mac) untuk memilih lebih dari satu.</p>
                        @error('siswa_ids') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div x-show="role === 'orang_tua'" x-cloak>
                        <label for="hubungan" class="block text-sm font-medium text-gray-700 mb-1">Hubungan (default)</label>
                        <select name="hubungan" id="hubungan" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                            <option value="Wali" {{ old('hubungan', 'Wali') === 'Wali' ? 'selected' : '' }}>Wali</option>
                            <option value="Ayah" {{ old('hubungan') === 'Ayah' ? 'selected' : '' }}>Ayah</option>
                            <option value="Ibu" {{ old('hubungan') === 'Ibu' ? 'selected' : '' }}>Ibu</option>
                        </select>
                    </div>
                    <div>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }} class="w-4 h-4 rounded-radius-sm border-gray-300 text-primary focus:ring-primary/30">
                            <span class="text-sm font-medium text-gray-700">Aktifkan akun ini</span>
                        </label>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
                    <x-button type="submit" variant="primary" size="md">Simpan</x-button>
                </div>
            </x-card>
        </form>
    </div>
@endsection
