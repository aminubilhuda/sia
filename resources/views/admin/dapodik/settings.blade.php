@php
$entityLabels = [
    'sekolah' => 'Data Sekolah',
    'peserta_didik' => 'Data Siswa',
    'pengguna' => 'Data Pengguna',
    'kelas' => 'Rombel/Kelas',
    'mata_pelajaran' => 'Mata Pelajaran',
    'anggota_kelas' => 'Anggota Kelas',
    'ekstrakurikuler' => 'Ekstrakurikuler',
    'jadwal' => 'Jadwal Pelajaran',
];
@endphp
@extends('layouts.admin')

@section('title', 'Pengaturan Dapodik')

@section('content')
<div class="max-w-3xl mx-auto">
    <form action="{{ route('admin.dapodik.settings.update') }}" method="POST">
        @csrf
        <x-card title="Pengaturan Dapodik" subtitle="Konfigurasi koneksi ke server Dapodik lokal">
            <div class="space-y-6">
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Base URL</label>
                        <input type="url" name="dapodik_base_url" value="{{ old('dapodik_base_url', $baseUrl) }}" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm font-mono focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('dapodik_base_url') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Token</label>
                        <input type="password" name="dapodik_api_key" value="{{ old('dapodik_api_key', $apiKey) }}" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm font-mono focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('dapodik_api_key') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">NPSN</label>
                        <input type="text" name="dapodik_npsn" value="{{ old('dapodik_npsn', $npsn) }}" maxlength="8" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                        @error('dapodik_npsn') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Timeout (detik)</label>
                        <input type="number" name="dapodik_timeout" value="{{ old('dapodik_timeout', $timeout) }}" min="5" max="120" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Retry</label>
                        <input type="number" name="dapodik_retry" value="{{ old('dapodik_retry', $retry) }}" min="0" max="10" class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Entity yang Di-sync</label>
                    @php $selectedEntities = old('dapodik_entities', $selectedEntities); @endphp
                    <div class="grid grid-cols-2 gap-2">
                        @foreach($entityLabels as $val => $label)
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="dapodik_entities[]" value="{{ $val }}" {{ in_array($val, $selectedEntities) ? 'checked' : '' }} class="rounded border-gray-300 text-primary focus:ring-primary/30">
                                <span class="text-sm text-gray-700">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Entity yang tidak memiliki endpoint Dapodik akan di-skip.</p>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3">
                <a href="{{ route('admin.dapodik.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Kembali</a>
                <x-button type="submit" variant="primary" size="md">Simpan Pengaturan</x-button>
            </div>
        </x-card>
    </form>
</div>
@endsection
