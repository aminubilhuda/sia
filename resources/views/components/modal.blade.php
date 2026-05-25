@props(['name', 'title' => null, 'maxWidth' => 'lg'])

@php
$maxWidths = ['sm' => 'max-w-sm', 'md' => 'max-w-md', 'lg' => 'max-w-lg', 'xl' => 'max-w-xl', '2xl' => 'max-w-2xl'];
@endphp

<div x-data="{ show: false, name: '{{ $name }}' }" x-show="show" x-on:open-modal.window="if ($event.detail === name) show = true" x-on:close-modal.window="if ($event.detail === name) show = false" x-on:keydown.escape.window="show = false" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" x-transition.duration.300ms>
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center">
        <div class="fixed inset-0 bg-gray-500/50 transition-opacity" x-on:click="show = false" aria-hidden="true"></div>
        <div class="relative bg-white rounded-radius-md shadow-lg border border-gray-200 {{ $maxWidths[$maxWidth] }} w-full mx-auto text-left overflow-hidden" x-trap.noscroll="show">
            @if ($title)
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                    <h3 class="text-base font-semibold text-gray-900 font-headline">{{ $title }}</h3>
                    <button type="button" @click="show = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif
            <div class="px-4 sm:px-6 py-4 max-h-[70vh] overflow-y-auto">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
