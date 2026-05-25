@props(['href', 'active' => false])

@php
$isActive = $active || request()->fullUrlIs($href);
$classes = $isActive
    ? 'flex items-center gap-3 px-3 py-2 text-sm font-medium text-primary bg-primary-light rounded-radius-sm'
    : 'flex items-center gap-3 px-3 py-2 text-sm font-medium text-gray-700 rounded-radius-sm hover:bg-gray-100 hover:text-gray-900';
@endphp

<a href="{{ $href }}" class="{{ $classes }}">
    {{ $slot }}
</a>
