@extends('layouts.admin')

@section('title', 'Detail Rapor')

@section('content')
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
        <div>
            <h2 class="text-xl font-semibold text-gray-900 font-headline">Detail Rapor</h2>
            <p class="text-sm text-gray-500 mt-1">{{ $rapor->siswa?->nama_lengkap ?? '-' }} — {{ $rapor->kelas?->nama_kelas ?? '-' }}</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.rapor.preview', $rapor) }}">
                <x-button variant="primary" size="sm">Pratinjau</x-button>
            </a>
            <a href="{{ route('admin.rapor.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Kembali</a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <x-card title="Identitas">
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between"><dt class="text-gray-500">Siswa</dt><dd class="font-medium text-gray-900">{{ $rapor->siswa?->nama_lengkap ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">NIS</dt><dd class="font-medium text-gray-900">{{ $rapor->siswa?->nis ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Kelas</dt><dd class="font-medium text-gray-900">{{ $rapor->kelas?->nama_kelas ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Semester</dt><dd class="font-medium text-gray-900">{{ $rapor->semester }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Tahun Pelajaran</dt><dd class="font-medium text-gray-900">{{ $rapor->tahunPelajaran?->nama ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Template</dt><dd class="font-medium text-gray-900">{{ $rapor->templateRapor?->nama ?? '-' }} ({{ $rapor->templateRapor?->tipe ?? '-' }})</dd></div>
            </dl>
        </x-card>
        <x-card title="Kehadiran">
            <div class="grid grid-cols-5 gap-2 text-center">
                <div class="bg-green-50 rounded-radius-sm p-2"><p class="text-xs text-gray-500">Hadir</p><p class="text-lg font-semibold">{{ $rapor->total_kehadiran_hadir ?? 0 }}</p></div>
                <div class="bg-yellow-50 rounded-radius-sm p-2"><p class="text-xs text-gray-500">Sakit</p><p class="text-lg font-semibold">{{ $rapor->total_kehadiran_sakit ?? 0 }}</p></div>
                <div class="bg-blue-50 rounded-radius-sm p-2"><p class="text-xs text-gray-500">Izin</p><p class="text-lg font-semibold">{{ $rapor->total_kehadiran_izin ?? 0 }}</p></div>
                <div class="bg-red-50 rounded-radius-sm p-2"><p class="text-xs text-gray-500">Alpa</p><p class="text-lg font-semibold">{{ $rapor->total_kehadiran_alpa ?? 0 }}</p></div>
                <div class="bg-gray-100 rounded-radius-sm p-2"><p class="text-xs text-gray-500">Efektif</p><p class="text-lg font-semibold">{{ $rapor->total_hari_efektif ?? 0 }}</p></div>
            </div>
        </x-card>
    </div>

    @if ($rapor->prestasi)
        <x-card title="Prestasi" class="mt-6">
            <p class="text-sm text-gray-700 whitespace-pre-line">{{ $rapor->prestasi }}</p>
        </x-card>
    @endif

    @if ($rapor->catatan_wali_kelas)
        <x-card title="Catatan Wali Kelas" class="mt-6">
            <p class="text-sm text-gray-700 whitespace-pre-line">{{ $rapor->catatan_wali_kelas }}</p>
        </x-card>
    @endif

    <x-card class="mt-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3 text-sm">
                <span class="text-gray-500">Status:</span>
                <x-chip variant="{{ $rapor->status === 'Terbit' ? 'completed' : ($rapor->status === 'Final' ? 'in-progress' : 'not-started') }}" type="status">{{ $rapor->status }}</x-chip>
                @if ($rapor->diterbitkan_at)
                    <span class="text-gray-400">|</span>
                    <span class="text-gray-500">Terbit: {{ $rapor->diterbitkan_at->format('d/m/Y H:i') }}</span>
                @endif
            </div>
            <div class="flex gap-3">
                @if ($rapor->status === 'Draft')
                    <a href="{{ route('admin.rapor.edit', $rapor) }}">
                        <x-button variant="secondary" size="sm">Edit</x-button>
                    </a>
                    <form action="{{ route('admin.rapor.publish', $rapor) }}" method="POST" onsubmit="return confirm('Terbitkan rapor ini?')">
                        @csrf
                        <x-button type="submit" variant="primary" size="sm">Terbitkan</x-button>
                    </form>
                @endif
                @if ($rapor->file_path)
                    <a href="{{ asset('storage/' . $rapor->file_path) }}" target="_blank">
                        <x-button variant="secondary" size="sm">Download PDF</x-button>
                    </a>
                @endif
            </div>
        </div>
    </x-card>
@endsection
