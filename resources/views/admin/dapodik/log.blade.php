@extends('layouts.admin')

@section('title', 'Log Sinkronisasi Dapodik')

@section('content')
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
    <div>
        <h2 class="text-xl font-semibold text-gray-900 font-headline">Log Sinkronisasi</h2>
        <p class="text-sm text-gray-500 mt-1">Riwayat sinkronisasi data Dapodik.</p>
    </div>
    <a href="{{ route('admin.dapodik.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Kembali ke Dashboard</a>
</div>

<x-card>
    @if($logs->isEmpty())
        <p class="text-gray-500 text-center py-8">Belum ada log sinkronisasi.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200 text-left text-xs text-gray-500 uppercase">
                        <th class="py-3 px-3 font-medium">Entity</th>
                        <th class="py-3 px-3 font-medium">Status</th>
                        <th class="py-3 px-3 font-medium text-right">Total</th>
                        <th class="py-3 px-3 font-medium text-right">Insert</th>
                        <th class="py-3 px-3 font-medium text-right">Update</th>
                        <th class="py-3 px-3 font-medium text-right">Gagal</th>
                        <th class="py-3 px-3 font-medium">Pesan</th>
                        <th class="py-3 px-3 font-medium">Waktu</th>
                        <th class="py-3 px-3 font-medium"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($logs as $log)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-3 font-medium">{{ $log->entity }}</td>
                            <td class="py-3 px-3">
                                <x-chip variant="{{ $log->status === 'success' ? 'success' : ($log->status === 'partial' ? 'warning' : 'error') }}">{{ $log->status }}</x-chip>
                            </td>
                            <td class="py-3 px-3 text-right">{{ number_format($log->total) }}</td>
                            <td class="py-3 px-3 text-right text-green-600">{{ number_format($log->inserted) }}</td>
                            <td class="py-3 px-3 text-right text-blue-600">{{ number_format($log->updated) }}</td>
                            <td class="py-3 px-3 text-right {{ $log->failed > 0 ? 'text-red-600 font-semibold' : 'text-gray-500' }}">{{ number_format($log->failed) }}</td>
                            <td class="py-3 px-3 text-xs text-gray-500 max-w-[200px] truncate">{{ $log->message ?? '-' }}</td>
                            <td class="py-3 px-3 text-xs text-gray-400 whitespace-nowrap">{{ $log->created_at->diffForHumans() }}</td>
                            <td class="py-3 px-3">
                                @if($log->errors)
                                    <a href="{{ route('admin.dapodik.log.show', $log) }}" class="text-primary hover:underline text-xs">Detail</a>
                                @else
                                    <span class="text-xs text-gray-300">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $logs->links() }}</div>
    @endif
</x-card>
@endsection
