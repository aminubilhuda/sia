@props(['variant' => 'default', 'type' => 'filter'])

@php
$filterStyles = [
    'default' => 'bg-gray-100 text-gray-700 border border-gray-200 hover:bg-gray-200',
    'selected' => 'bg-primary-light text-primary border border-primary',
];
$statusStyles = [
    'completed' => 'bg-green-100 text-green-700',
    'in-progress' => 'bg-orange-100 text-orange-700',
    'not-started' => 'bg-gray-100 text-gray-600',
    'locked' => 'bg-gray-200 text-gray-400',
];
$badgeStyles = [
    'success' => 'bg-green-100 text-green-700',
    'warning' => 'bg-yellow-100 text-yellow-700',
    'error' => 'bg-red-100 text-red-700',
    'info' => 'bg-blue-100 text-blue-700',
];
$style = $badgeStyles[$variant] ?? ($type === 'filter' ? ($filterStyles[$variant] ?? $filterStyles['default']) : ($statusStyles[$variant] ?? $statusStyles['not-started']));
@endphp

<span class="inline-flex items-center px-3 py-0.5 rounded-radius-pill text-xs font-medium {{ $style }}">
    {{ $slot }}
</span>
