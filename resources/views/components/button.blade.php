@props(['variant' => 'primary', 'size' => 'md', 'type' => 'button', 'disabled' => false])

@php
$variants = [
    'primary' => 'bg-primary text-white border border-transparent hover:bg-primary-hover',
    'secondary' => 'bg-white text-primary border border-primary hover:bg-primary-light',
    'ghost' => 'bg-transparent text-primary border border-transparent hover:bg-primary-light',
    'destructive' => 'bg-error text-white border border-transparent hover:bg-red-700',
];
$sizes = [
    'sm' => 'text-sm px-3 py-1.5 rounded-radius-sm',
    'md' => 'text-base px-5 py-2.5 rounded-radius-md',
    'lg' => 'text-lg px-7 py-3.5 rounded-radius-md',
];
$disabledClasses = $disabled ? 'opacity-50 cursor-not-allowed pointer-events-none' : '';
@endphp

<button type="{{ $type }}" {{ $disabled ? 'disabled' : '' }} class="inline-flex items-center justify-center gap-2 font-semibold transition-colors duration-150 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 {{ $variants[$variant] }} {{ $sizes[$size] }} {{ $disabledClasses }}" {{ $attributes->except('class') }}>
    {{ $slot }}
</button>
