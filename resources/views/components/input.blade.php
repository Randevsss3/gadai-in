@props([
    'name' => null,
    'id' => null,
    'label' => null,
    'type' => 'text',
    'value' => null,
    'placeholder' => null,
    'hint' => null,
    'error' => null,
    'required' => false,
    'mono' => false,
    'prefix' => null,
])

@php
    $id = $id ?? $name ?? 'input-'.str()->random(8);
    $fieldError = $error ?? ($name ? $errors->first($name) : null);

    $inputClasses = 'block w-full rounded-xl border bg-surface px-3.5 py-2.5 text-sm text-ink shadow-sm '
        .'placeholder:text-muted/60 transition focus:outline-none focus:ring-2 '
        .($mono ? 'font-mono tabular-nums ' : '')
        .($fieldError
            ? 'border-red-300 focus:border-red-400 focus:ring-red-500/20'
            : 'border-line focus:border-brand-orange focus:ring-brand-orange/20')
        .($prefix ? ' pl-10' : '');
@endphp

<div {{ $attributes->only('class') }}>
    @if ($label)
        <label for="{{ $id }}" class="mb-1.5 block text-sm font-medium text-ink">
            {{ $label }}@if ($required)<span class="text-brand-orange"> *</span>@endif
        </label>
    @endif

    <div class="relative">
        @if ($prefix)
            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center font-mono text-sm text-muted">
                {{ $prefix }}
            </span>
        @endif

        <input
            id="{{ $id }}"
            @if ($name) name="{{ $name }}" @endif
            type="{{ $type }}"
            @if ($name) value="{{ old($name, $value) }}" @elseif ($value !== null) value="{{ $value }}" @endif
            placeholder="{{ $placeholder }}"
            @if ($required) required @endif
            {{ $attributes->except(['class'])->merge(['class' => $inputClasses]) }}
        >
    </div>

    @if ($fieldError)
        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $fieldError }}</p>
    @elseif ($hint)
        <p class="mt-1.5 text-xs text-muted">{{ $hint }}</p>
    @endif
</div>
