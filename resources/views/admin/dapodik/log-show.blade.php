@extends('layouts.admin')

@section('title', 'Detail Log Sinkronisasi')

@section('content')
<div class="max-w-3xl mx-auto">
    <a href="{{ route('admin.dapodik.log') }}" class="text-sm text-gray-500 hover:text-gray-700 mb-4 inline-block">← Kembali ke Log</a>

    <x-card title="Detail Sinkronisasi" subtitle="{{ $log->entity }} — {{ $log->created_at->isoFormat('DD MMM YYYY HH:mm') }}">
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div class="bg-gray-50 rounded-radius-md p-3">
                <p class="text-xs text-gray-500">Status</p>
                <x-chip variant="{{ $log->status === 'success' ? 'success' : ($log->status === 'partial' ? 'warning' : 'error') }}" class="mt-1">{{ $log->status }}</x-chip>
            </div>
            <div class="bg-gray-50 rounded-radius-md p-3">
                <p class="text-xs text-gray-500">Entity</p>
                <p class="text-sm font-medium mt-1">{{ $log->entity }}</p>
            </div>
            <div class="bg-gray-50 rounded-radius-md p-3">
                <p class="text-xs text-gray-500">Total</p>
                <p class="text-sm font-medium mt-1">{{ number_format($log->total) }}</p>
            </div>
            <div class="bg-gray-50 rounded-radius-md p-3">
                <p class="text-xs text-gray-500">Berhasil (Insert + Update)</p>
                <p class="text-sm font-medium mt-1 text-green-600">{{ number_format($log->inserted + $log->updated) }}</p>
            </div>
            @if($log->failed > 0)
                <div class="bg-red-50 rounded-radius-md p-3">
                    <p class="text-xs text-gray-500">Gagal</p>
                    <p class="text-sm font-medium mt-1 text-red-600">{{ number_format($log->failed) }}</p>
                </div>
            @endif
            @if($log->message)
                <div class="bg-gray-50 rounded-radius-md p-3 col-span-2">
                    <p class="text-xs text-gray-500">Pesan</p>
                    <p class="text-sm mt-1">{{ $log->message }}</p>
                </div>
            @endif
        </div>

        @if($log->errors && count($log->errors) > 0)
            <div class="border-t border-gray-100 pt-4">
                <h4 class="text-sm font-semibold text-gray-800 mb-3">Daftar Error</h4>
                <div class="space-y-2">
                    @foreach($log->errors as $error)
                        <div class="bg-red-50 border border-red-100 rounded-radius-md p-3">
                            <p class="text-xs text-red-700 font-mono">{{ is_string($error) ? $error : ($error['error'] ?? json_encode($error)) }}</p>
                            @if(is_array($error) && isset($error['id']))
                                <p class="text-xs text-gray-500 mt-0.5">ID: {{ $error['id'] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </x-card>
</div>
@endsection
