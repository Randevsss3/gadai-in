@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
])

@php
    $variants = [
        'primary' => 'bg-brand-orange text-white shadow-sm hover:bg-brand-orange-hover focus-visible:ring-brand-orange/40',
        'navy' => 'bg-brand-navy text-white shadow-sm hover:bg-brand-navy-active focus-visible:ring-brand-navy/30',
        'outline' => 'border border-line bg-surface text-brand-navy hover:border-brand-navy/30 hover:bg-canvas focus-visible:ring-brand-navy/20',
        'ghost' => 'text-brand-navy hover:bg-brand-navy/5 focus-visible:ring-brand-navy/20',
        'danger' => 'bg-red-600 text-white shadow-sm hover:bg-red-700 focus-visible:ring-red-500/40',
        'coral' => 'bg-red-500 text-white shadow-sm hover:bg-red-600 focus-visible:ring-red-500/40',
        'emerald' => 'bg-emerald-600 text-white shadow-sm hover:bg-emerald-700 focus-visible:ring-emerald-500/40',
        'yellow' => 'bg-brand-yellow text-ink shadow-sm hover:bg-yellow-400 focus-visible:ring-brand-yellow/50',
    ];

    $sizes = [
        'sm' => 'h-9 px-3.5 text-sm',
        'md' => 'h-11 px-5 text-sm',
        'lg' => 'h-12 px-6 text-base',
    ];

    $classes = 'inline-flex items-center justify-center gap-2 rounded-xl font-sans font-semibold transition '
        .'focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 '
        .($variants[$variant] ?? $variants['primary']).' '.($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
