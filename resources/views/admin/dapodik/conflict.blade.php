@extends('layouts.admin')

@section('title', 'Konflik Data Dapodik')

@section('content')
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
    <div>
        <h2 class="text-xl font-semibold text-gray-900 font-headline">Konflik Data</h2>
        <p class="text-sm text-gray-500 mt-1">Perbedaan data antara SIAKAD dan Dapodik.</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.dapodik.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Kembali ke Dashboard</a>
        <a href="{{ route('admin.dapodik.conflict') }}" class="text-sm text-primary hover:underline">↻ Refresh</a>
    </div>
</div>

@if(empty($conflicts))
    <x-card>
        <div class="text-center py-8">
            <svg class="w-16 h-16 mx-auto text-green-300 mb-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <p class="text-gray-500 mb-2">Tidak ada konflik data.</p>
            <p class="text-sm text-gray-400">Data SIAKAD sudah sinkron dengan Dapodik.</p>
        </div>
    </x-card>
@else
    <div class="grid grid-cols-1 gap-6">
        @foreach($conflicts as $entity => $items)
            <x-card title="{{ ucfirst($entity) }}" subtitle="{{ count($items) }} data dengan perbedaan">
                <div class="space-y-4">
                    @foreach($items as $item)
                        <div class="border border-yellow-200 bg-yellow-50 rounded-radius-md p-4">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="text-sm font-semibold text-gray-800">{{ $item['nama'] }}</h4>
                                <span class="text-xs text-gray-500 font-mono">ID: {{ $item['id'] }}</span>
                            </div>
                            <div class="space-y-1">
                                @foreach($item['perbedaan'] as $field => $values)
                                    <div class="grid grid-cols-3 gap-2 text-xs">
                                        <span class="text-gray-500 font-medium">{{ $field }}</span>
                                        <span class="text-red-600 font-mono">{{ Str::limit($values['dapodik'], 30) }}</span>
                                        <span class="text-blue-600 font-mono">{{ Str::limit($values['lokal'], 30) }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-card>
        @endforeach
    </div>
@endif
@endsection
