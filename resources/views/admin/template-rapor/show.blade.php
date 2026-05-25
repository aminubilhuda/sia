@extends('layouts.admin')

@section('title', 'Detail Template Rapor')

@section('content')
    <div class="max-w-2xl mx-auto">
        <x-card title="Detail Template Rapor">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Kurikulum</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $templateRapor->kurikulum?->nama ?? '-' }} ({{ $templateRapor->kurikulum?->kode ?? '-' }})</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Tipe</p>
                    <div class="mt-1">
                        <x-chip variant="{{ $templateRapor->tipe == 'A' ? 'completed' : 'in-progress' }}" type="status">Tipe {{ $templateRapor->tipe }}</x-chip>
                    </div>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Nama</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $templateRapor->nama }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Jenjang</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $templateRapor->jenjang }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Status</p>
                    <div class="mt-1">
                        <x-chip variant="{{ $templateRapor->is_active ? 'completed' : 'not-started' }}" type="status">{{ $templateRapor->is_active ? 'Aktif' : 'Tidak Aktif' }}</x-chip>
                    </div>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Template Path</p>
                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $templateRapor->template_path ?? '-' }}</p>
                </div>
            </div>

            @if ($templateRapor->konfigurasi)
                <div class="mt-6 pt-4 border-t border-gray-100">
                    <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Konfigurasi</p>
                    <div class="bg-gray-50 rounded-radius-sm p-4">
                        @php $konfig = is_string($templateRapor->konfigurasi) ? json_decode($templateRapor->konfigurasi, true) : $templateRapor->konfigurasi; @endphp
                        @if ($konfig)
                            <pre class="text-xs font-mono text-gray-700 whitespace-pre-wrap">{{ json_encode($konfig, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                        @else
                            <p class="text-sm text-gray-500">{{ $templateRapor->konfigurasi }}</p>
                        @endif
                    </div>
                </div>
            @endif

            <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between">
                <a href="{{ route('admin.template-rapor.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Kembali</a>
                <a href="{{ route('admin.template-rapor.edit', $templateRapor) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-radius-md hover:bg-primary-hover transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                    Edit
                </a>
            </div>
        </x-card>
    </div>
@endsection
