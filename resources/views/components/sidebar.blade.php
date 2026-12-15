@props(['variant' => 'admin', 'active' => 'dashboard', 'static' => false, 'pendingCount' => null])

@php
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
            'badge' => ($pendingCount !== null && (int) $pendingCount > 0) ? (string) $pendingCount : null,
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
    ];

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
            <img
                src="{{ asset('images/gadai-in-logo.png') }}"
                alt="Logo Gadai-In"
                class="h-10 w-10 rounded-xl bg-white p-0.5 object-contain shadow-sm"
            >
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
        Panel Admin Outlet
    </p>

    <nav class="flex-1 space-y-1 overflow-y-auto px-3 pb-6">
        @foreach ($adminMenu as $item)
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
                AD
            </span>
            <div class="min-w-0">
                <p class="truncate text-sm font-semibold text-white">Admin Gadai</p>
                <p class="truncate text-xs text-white/50">admin@gadai-in.id</p>
            </div>
            <a href="{{ url('/admin/login') }}" class="ml-auto rounded-lg p-1.5 text-white/60 transition hover:bg-white/10 hover:text-white" title="Keluar">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1" />
                </svg>
            </a>
        </div>
    </div>
</aside>
