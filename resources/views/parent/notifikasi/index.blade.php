@extends('layouts.parent')
@section('title', 'Notifikasi')

@section('content')
<div x-data>
    @if($notifications->isEmpty())
        <x-card>
            <p class="text-gray-500 text-center py-8">Tidak ada notifikasi.</p>
        </x-card>
    @else
        <div class="space-y-2">
            @foreach($notifications as $notif)
                <x-card class="{{ $notif->is_read ? 'opacity-75' : 'border-l-4 border-l-primary' }}">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-gray-800 {{ !$notif->is_read ? 'font-semibold' : '' }}">{{ $notif->title }}</p>
                            @if($notif->message)
                                <p class="text-xs text-gray-500 mt-0.5">{{ $notif->message }}</p>
                            @endif
                            <p class="text-[10px] text-gray-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                        </div>
                        @if(!$notif->is_read)
                            <button @click="fetch('{{ route('parent.notifikasi.read', $notif->id) }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } }).then(() => { $el.closest('[x-data]').querySelector('.unread-badge')?.remove(); $el.remove(); })" class="shrink-0 text-xs text-primary hover:underline">
                                Tandai Dibaca
                            </button>
                        @endif
                    </div>
                </x-card>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
@endsection
