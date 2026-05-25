@props(['title' => null, 'subtitle' => null, 'padding' => true])

<div class="bg-white rounded-radius-md border border-gray-200 shadow-md hover:shadow-lg transition-shadow duration-200">
    @if ($title)
        <div class="px-4 sm:px-6 py-4 border-b border-gray-100">
            <h3 class="text-base font-semibold text-gray-900 font-headline">{{ $title }}</h3>
            @if ($subtitle)
                <p class="text-sm text-gray-500 mt-0.5">{{ $subtitle }}</p>
            @endif
        </div>
    @endif
    <div @class(['px-4 sm:px-6 py-4' => $padding])>
        {{ $slot }}
    </div>
</div>
