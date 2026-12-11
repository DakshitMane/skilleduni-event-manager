@props(['type'])

@php
    $colors = [
        'holiday' => 'bg-green-100 text-green-800 ring-green-600/20',
        'exam' => 'bg-red-100 text-red-800 ring-red-600/20',
        'meeting' => 'bg-amber-100 text-amber-800 ring-amber-600/20',
        'event' => 'bg-indigo-100 text-indigo-800 ring-indigo-600/20',
    ];
@endphp

<span {{ $attributes->merge([
    'class' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium capitalize ring-1 ring-inset '
        . ($colors[$type] ?? 'bg-gray-100 text-gray-800 ring-gray-500/20'),
]) }}>
    {{ $type }}
</span>
