@props(['status'])

@php
    $classes = match($status) {
        'tersedia' => 'bg-green-500',
        'tidak tersedia' => 'bg-yellow-500',
        'rusak' => 'bg-red-500',
        default => 'bg-gray-500',
    };
@endphp

<span {{ $attributes->merge([
        'class' => "px-2 py-1 rounded text-white text-xs font-semibold $classes"
    ]) }}>
    {{ ucfirst($status) }}
</span>
