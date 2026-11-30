@props(['padding' => 'md'])

@php
    $pads = [
        'none' => '',
        'sm' => 'p-4',
        'md' => 'p-6',
        'lg' => 'p-8',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-line bg-surface shadow-card '.($pads[$padding] ?? $pads['md'])]) }}>
    {{ $slot }}
</div>
