@props(['type'])

@php
    $classes = match ((int) $type) {
        1 => 'bg-blue-100 text-blue-800',
        2 => 'bg-yellow-100 text-yellow-800',
        3 => 'bg-green-100 text-green-800',
        4 => 'bg-red-100 text-red-800',
        default => 'bg-gray-100 text-gray-800',

    };
@endphp

<span>
    {{ $slot }}
</span>