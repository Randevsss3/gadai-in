@props(['variant' => 'customer', 'active' => 'dashboard', 'static' => false, 'pendingCount' => null])

@php
    $customerMenu = [
        [
            'key' => 'dashboard',
            'label' => 'Dashboard',
            'href' => url('/dashboard'),
            'icon' => 'M3 12l9-9 9 9M5 10v10a1 1 0 001 1h4v-6h4v6h4a1 1 0 001-1V10',
        ],
        [
            'key' => 'transactions',
            'label' => 'Transaksi Saya',
            'href' => url('/transaksi'),
            'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
        ],
        [
            'key' => 'new',
            'label' => 'Ajukan Gadai',
            'href' => url('/pengajuan/baru'),
            'icon' => 'M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
        [
            'key' => 'profile',
            'label' => 'Profil',
            'href' => url('/profil'),
            'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
        ],
    ];

    $adminMenu = [
        [
            'key' => 'dashboard',
            'label' => 'Dashboard',
            'href' => url('/admin/dashboard'),
            'icon' => 'M3 12l9-9 9 9M5 10v10a1 1 0 001 1h4v-6h4v6h4a1 1 0 001-1V10',
        ],
        [
            'key' => 'customers',
            'label' => 'Pelanggan',
            'href' => url('/admin/pelanggan'),
            'icon' => 'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m10-2.13a4 4 0 11-8 0 4 4 0 018 0z',
        ],
        [
            'key' => 'transactions',
            'label' => 'Transaksi',
            'href' => url('/admin/transaksi'),
            'badge' => $pendingCount !== null ? (string) $pendingCount : '3',
            'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
        ],
        [
            'key' => 'payments',
            'label' => 'Pembayaran',
            'href' => url('/admin/pembayaran'),
            'icon' => 'M2 7h20v10H2zM6 12h.01M18 12h.01M12 10a2 2 0 100 4 2 2 0 000-4z',
        ],
        [
            'key' => 'reports',
            'label' => 'Laporan',
            'href' => url('/admin/laporan'),
            'icon' => 'M9 17v-6m4 6V7m4 10v-3M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z',
        ],
        [
            'key' => 'settings',
            'label' => 'Pengaturan',
            'href' => url('/admin/pengaturan'),
            'icon' => 'M10.325 4.317a1 1 0 011.35 0l.586.586a1 1 0 00.97.243l.77-.257a1 1 0 011.288.951V7.84a1 1 0 00.758.97l.77.257a1 1 0 01.707 1.217l-.243.77a1 1 0 00.243.97l.586.586a1 1 0 010 1.35l-.586.586a1 1 0 00-.243.97l.243.77a1 1 0 01-.707 1.217l-.77.257a1 1 0 00-.758.97v.77a1 1 0 01-1.288.951l-.77-.257a1 1 0 00-.97.243l-.586.586a1 1 0 01-1.35 0l-.586-.586a1 1 0 00-.97-.243l-.77.257a1 1 0 01-1.288-.951V16.16a1 1 0 00-.758-.97l-.77-.257a1 1 0 01-.707-1.217l.243-.77a1 1 0 00-.243-.97l-.586-.586a1 1 0 010-1.35l.586-.586a1 1 0 00.243-.97l-.243-.77a1 1 0 01.707-1.217l.77-.257a1 1 0 00.758-.97V4.84a1 1 0 011.288-.951l.77.257a1 1 0 00.97-.243l.586-.586zM15 12a3 3 0 11-6 0 3 3 0 016 0z',
        ],
        [
            'key' => 'officers',
            'label' => 'Petugas',
            'href' => url('/admin/petugas'),
            'icon' => 'M12 3l7 3v5c0 4.5-3 8.5-7 10-4-1.5-7-5.5-7-10V6l7-3zM12 8v4m0 4h.01',
        ],
    ];

    $items = $variant === 'admin' ? $adminMenu : $customerMenu;
    $roleLabel = $variant === 'admin' ? 'Panel Admin' : 'Portal Nasabah';
    $base = ($static ? 'relative' : 'fixed inset-y-0 left-0 z-40')
        .' flex w-64 shrink-0 flex-col bg-brand-navy text-white shadow-sidebar transition-transform duration-200';
@endphp

<aside
    {{ $attributes->merge(['class' => $base]) }}
    @unless ($static)
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    @endunless
>
    <div class="flex h-16 items-center justify-between gap-2 px-5">
        <a href="{{ url('/') }}" class="flex items-center gap-2.5">
            <span class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-brand-yellow">
                <span class="h-3.5 w-3.5 rounded-full bg-brand-yellow"></span>
            </span>
            <span class="font-display text-lg font-semibold tracking-tight text-brand-yellow">Gadai-In</span>
        </a>

        @unless ($static)
            <button
                type="button"
                x-on:click="sidebarOpen = false"
                class="rounded-lg p-1.5 text-white/70 transition hover:bg-white/10 hover:text-white lg:hidden"
                aria-label="Tutup menu"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        @endunless
    </div>

    <p class="px-5 pb-4 text-[11px] font-semibold uppercase tracking-[0.18em] text-white/50">
        {{ $roleLabel }}
    </p>

    <nav class="flex-1 space-y-1 overflow-y-auto px-3 pb-6">
        @foreach ($items as $item)
            @php $isActive = $active === $item['key']; @endphp
            <a
                href="{{ $item['href'] }}"
                @if ($isActive) aria-current="page" @endif
                class="group flex items-center gap-3 rounded-lg border-l-4 px-3 py-2.5 text-sm font-medium transition
                    {{ $isActive
                        ? 'border-brand-orange bg-brand-navy-active text-white'
                        : 'border-transparent text-white/70 hover:bg-white/5 hover:text-white' }}"
            >
                <svg
                    class="h-5 w-5 shrink-0 {{ $isActive ? 'text-brand-yellow' : 'text-white/60 group-hover:text-white' }}"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                </svg>
                <span>{{ $item['label'] }}</span>
                @if (! empty($item['badge']))
                    <span class="ml-auto rounded-full bg-brand-orange px-2 py-0.5 text-[10px] font-bold text-white">
                        {{ $item['badge'] }}
                    </span>
                @endif
            </a>
        @endforeach
    </nav>

    <div class="border-t border-white/10 p-3">
        <div class="flex items-center gap-3 rounded-xl bg-white/5 px-3 py-2.5">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-yellow font-display text-sm font-bold text-brand-navy">
                {{ $variant === 'admin' ? 'PG' : 'AN' }}
            </span>
            <div class="min-w-0">
                <p class="truncate text-sm font-semibold text-white">
                    {{ $variant === 'admin' ? 'Petugas Gadai' : 'Ana Nasabah' }}
                </p>
                <p class="truncate text-xs text-white/50">
                    {{ $variant === 'admin' ? 'admin@gadai-in.id' : 'nasabah@gadai-in.id' }}
                </p>
            </div>
            <a href="{{ url('/login') }}" class="ml-auto rounded-lg p-1.5 text-white/60 transition hover:bg-white/10 hover:text-white" title="Keluar">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1" />
                </svg>
            </a>
        </div>
    </div>
</aside>
