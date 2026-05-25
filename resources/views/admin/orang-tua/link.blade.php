@extends('layouts.admin')

@section('title', 'Link Orang Tua — Siswa')

@section('content')
<div class="max-w-3xl mx-auto">
    <form action="{{ route('admin.orang-tua.link.store') }}" method="POST">
        @csrf
        <x-card title="Link Orang Tua ke Siswa" subtitle="Hubungkan akun orang tua dengan satu atau lebih siswa">
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label for="user_id" class="block text-sm font-medium text-gray-700 mb-1">Pilih Orang Tua <span class="text-error">*</span></label>
                    <select name="user_id" id="user_id" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        <option value="">-- Pilih Orang Tua --</option>
                        @foreach ($users as $u)
                            <option value="{{ $u->id }}" {{ old('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }} ({{ $u->email }})</option>
                        @endforeach
                    </select>
                    @error('user_id') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="siswa_ids" class="block text-sm font-medium text-gray-700 mb-1">Pilih Siswa <span class="text-error">*</span></label>
                    <select name="siswa_ids[]" id="siswa_ids" multiple class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all min-h-[200px]">
                        @foreach ($siswa as $s)
                            <option value="{{ $s->id }}" {{ in_array($s->id, old('siswa_ids', [])) ? 'selected' : '' }}>{{ $s->nama_lengkap }} ({{ $s->nisn ?? $s->nis }}) — {{ $s->kelas?->nama_kelas ?? '-' }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-gray-500">Gunakan Ctrl+Click (Windows) atau Cmd+Click (Mac) untuk memilih lebih dari satu.</p>
                    @error('siswa_ids') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="hubungan" class="block text-sm font-medium text-gray-700 mb-1">Hubungan <span class="text-error">*</span></label>
                    <select name="hubungan" id="hubungan" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        <option value="Wali" {{ old('hubungan') === 'Wali' ? 'selected' : '' }}>Wali</option>
                        <option value="Ayah" {{ old('hubungan') === 'Ayah' ? 'selected' : '' }}>Ayah</option>
                        <option value="Ibu" {{ old('hubungan') === 'Ibu' ? 'selected' : '' }}>Ibu</option>
                    </select>
                    @error('hubungan') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3">
                <a href="{{ route('admin.orang-tua.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Kembali</a>
                <x-button type="submit" variant="primary" size="md">Link-kan</x-button>
            </div>
        </x-card>
    </form>
</div>
@endsection
