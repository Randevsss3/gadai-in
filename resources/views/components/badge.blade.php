@props(['status' => null, 'color' => null, 'label' => null])

@php
    $statusMap = [
        'active' => ['label' => 'Aktif', 'class' => 'border-emerald-200 bg-emerald-50 text-emerald-700'],
        'completed' => ['label' => 'Lunas', 'class' => 'border-emerald-200 bg-emerald-50 text-emerald-700'],
        'pending' => ['label' => 'Menunggu Verifikasi', 'class' => 'border-amber-200 bg-amber-50 text-amber-800'],
        'rejected' => ['label' => 'Ditolak', 'class' => 'border-red-200 bg-red-50 text-red-700'],
        'overdue' => ['label' => 'Jatuh Tempo', 'class' => 'border-red-200 bg-red-50 text-red-700'],
        'auction' => ['label' => 'Siap Lelang', 'class' => 'border-red-300 bg-red-100 text-red-800'],
        'premium' => ['label' => 'Premium', 'class' => 'border-yellow-300 bg-brand-yellow/20 text-ink'],
    ];

    $colorMap = [
        'navy' => 'border-brand-navy/20 bg-brand-navy/10 text-brand-navy',
        'orange' => 'border-brand-orange/20 bg-brand-orange/10 text-brand-orange-hover',
        'yellow' => 'border-brand-yellow/60 bg-brand-yellow/20 text-ink',
        'emerald' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
        'amber' => 'border-amber-200 bg-amber-50 text-amber-800',
        'red' => 'border-red-200 bg-red-50 text-red-700',
        'neutral' => 'border-line bg-canvas text-muted',
    ];

    $style = $color
        ? ($colorMap[$color] ?? $colorMap['neutral'])
        : ($statusMap[$status]['class'] ?? $colorMap['neutral']);

    $resolvedLabel = $label
        ?? ($status && isset($statusMap[$status]) ? $statusMap[$status]['label'] : null);
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-xs font-semibold '.$style]) }}>
    {{ $resolvedLabel ?? $slot }}
</span>
