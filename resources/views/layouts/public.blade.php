<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Gadai-In — Layanan Gadai Cepat, Aman, dan Terpercaya')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/gadai-in-logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Readex+Pro:wght@500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas font-sans text-ink antialiased">
    <div class="flex min-h-screen flex-col" x-data="{ mobileOpen: false }">
        <header class="sticky top-0 z-30 border-b border-line/80 bg-canvas/90 backdrop-blur">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                    <img
                        src="{{ asset('images/gadai-in-logo.png') }}"
                        alt="Logo Gadai-In"
                        class="h-10 w-10 rounded-xl bg-white p-0.5 object-contain shadow-sm ring-1 ring-line"
                    >
                    <span class="font-display text-lg font-semibold tracking-tight text-brand-navy">Gadai-In</span>
                </a>

                <nav class="hidden items-center gap-1 md:flex" aria-label="Navigasi utama">
                    <a href="{{ url('/') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-muted transition hover:bg-brand-navy/5 hover:text-brand-navy">Beranda</a>
                    <a href="{{ url('/#cara-kerja') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-muted transition hover:bg-brand-navy/5 hover:text-brand-navy">Alur Gadai</a>
                    <a href="{{ url('/#kategori') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-muted transition hover:bg-brand-navy/5 hover:text-brand-navy">Kategori Barang</a>
                    <a href="{{ url('/#hubungi-kami') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-muted transition hover:bg-brand-navy/5 hover:text-brand-navy">Hubungi Kami</a>
                </nav>

                <div class="hidden items-center gap-2 md:flex">
                    <x-button variant="primary" size="sm" :href="url('/#hubungi-kami')">Hubungi Admin</x-button>
                </div>

                <button
                    type="button"
                    x-on:click="mobileOpen = ! mobileOpen"
                    class="rounded-lg p-2 text-brand-navy transition hover:bg-brand-navy/5 md:hidden"
                    :aria-expanded="mobileOpen.toString()"
                    aria-label="Buka menu"
                >
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>
            </div>

            <div x-show="mobileOpen" x-cloak x-transition class="border-t border-line bg-surface md:hidden">
                <nav class="mx-auto flex max-w-7xl flex-col gap-1 px-4 py-4 sm:px-6" aria-label="Navigasi seluler">
                    <a href="{{ url('/') }}" x-on:click="mobileOpen = false" class="rounded-lg px-3 py-2 text-sm font-medium text-ink hover:bg-canvas">Beranda</a>
                    <a href="{{ url('/#cara-kerja') }}" x-on:click="mobileOpen = false" class="rounded-lg px-3 py-2 text-sm font-medium text-ink hover:bg-canvas">Alur Gadai</a>
                    <a href="{{ url('/#kategori') }}" x-on:click="mobileOpen = false" class="rounded-lg px-3 py-2 text-sm font-medium text-ink hover:bg-canvas">Kategori Barang</a>
                    <a href="{{ url('/#hubungi-kami') }}" x-on:click="mobileOpen = false" class="rounded-lg px-3 py-2 text-sm font-medium text-ink hover:bg-canvas">Hubungi Kami</a>
                    <div class="mt-2">
                        <x-button variant="primary" size="sm" class="w-full" :href="url('/#hubungi-kami')">Hubungi Admin</x-button>
                    </div>
                </nav>
            </div>
        </header>

        <main class="flex-1">
            @yield('content')
        </main>

        <footer class="bg-brand-navy text-white">
            <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1.2fr] lg:px-8">
                <div class="space-y-4">
                    <div class="flex items-center gap-2.5">
                        <img
                            src="{{ asset('images/gadai-in-logo.png') }}"
                            alt="Logo Gadai-In"
                            class="h-10 w-10 rounded-xl bg-white p-0.5 object-contain shadow-sm"
                        >
                        <span class="font-display text-lg font-semibold text-brand-yellow">Gadai-In</span>
                    </div>
                    <p class="max-w-sm font-sans text-sm leading-relaxed text-white/65">
                        Solusi gadai outlet yang transparan, aman, dan terpercaya untuk kebutuhan dana Anda. Proses langsung di kantor dengan penyimpanan brankas aman dan Surat Gadai resmi.
                    </p>
                </div>

                <div>
                    <h2 class="font-display text-sm font-semibold text-white">Navigasi</h2>
                    <ul class="mt-4 space-y-2.5 font-sans text-sm text-white/65">
                        <li><a href="{{ url('/') }}" class="transition hover:text-brand-yellow">Beranda</a></li>
                        <li><a href="{{ url('/#cara-kerja') }}" class="transition hover:text-brand-yellow">Alur Gadai</a></li>
                        <li><a href="{{ url('/#kategori') }}" class="transition hover:text-brand-yellow">Kategori Barang</a></li>
                        <li><a href="{{ url('/#hubungi-kami') }}" class="transition hover:text-brand-yellow">Hubungi Kami</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="font-display text-sm font-semibold text-white">Layanan</h2>
                    <ul class="mt-4 space-y-2.5 font-sans text-sm text-white/65">
                        <li><a href="{{ url('/#kategori') }}" class="transition hover:text-brand-yellow">Gadai Emas &amp; Logam Mulia</a></li>
                        <li><a href="{{ url('/#kategori') }}" class="transition hover:text-brand-yellow">Gadai Elektronik</a></li>
                        <li><a href="{{ url('/#kategori') }}" class="transition hover:text-brand-yellow">Gadai Kendaraan</a></li>
                        <li><a href="{{ url('/admin/login') }}" class="transition hover:text-brand-yellow">Portal Admin</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="font-display text-sm font-semibold text-white">Outlet &amp; Kontak</h2>
                    <ul class="mt-4 space-y-3 font-sans text-sm text-white/65">
                        <li class="flex items-start gap-2.5">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-yellow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h2l2 5-2 1a11 11 0 005 5l1-2 5 2v2a2 2 0 01-2 2A16 16 0 013 5z" />
                            </svg>
                            <span class="font-mono text-sm tabular-nums">0812-3456-7890</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-yellow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16v12H4zM4 7l8 6 8-6" />
                            </svg>
                            <span>cs@gadai-in.id</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-yellow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.1 7-11a7 7 0 10-14 0c0 5.9 7 11 7 11z" />
                                <circle cx="12" cy="10" r="2.5" />
                            </svg>
                            <span>Jl. Asia Afrika No. 1, Bandung<br>Senin–Sabtu, 08.00–17.00 WIB</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/10">
                <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-4 font-sans text-xs text-white/45 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
                    <p>&copy; {{ date('Y') }} Gadai-In. Seluruh hak cipta dilindungi.</p>
                    <div class="flex items-center gap-4">
                        <a href="{{ url('/#faq') }}" class="transition hover:text-brand-yellow">FAQ</a>
                        <a href="{{ url('/#hubungi-kami') }}" class="transition hover:text-brand-yellow">Kontak Admin</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
