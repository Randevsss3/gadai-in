<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Gadai-In — Gadai Online Cepat, Aman, dan Terpercaya')</title>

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
                    <span class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-brand-navy">
                        <span class="h-3.5 w-3.5 rounded-full bg-brand-orange"></span>
                    </span>
                    <span class="font-display text-lg font-semibold tracking-tight text-brand-navy">Gadai-In</span>
                </a>

                <nav class="hidden items-center gap-1 md:flex" aria-label="Navigasi utama">
                    <a href="{{ url('/') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-muted transition hover:bg-brand-navy/5 hover:text-brand-navy">Beranda</a>
                    <a href="{{ url('/simulasi') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-muted transition hover:bg-brand-navy/5 hover:text-brand-navy">Simulasi</a>
                    <a href="{{ url('/#cara-kerja') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-muted transition hover:bg-brand-navy/5 hover:text-brand-navy">Cara Kerja</a>
                </nav>

                <div class="hidden items-center gap-2 md:flex">
                    <x-button variant="outline" size="sm" :href="url('/login')">Masuk</x-button>
                    <x-button variant="primary" size="sm" :href="url('/register')">Daftar</x-button>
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
                    <a href="{{ url('/') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-ink hover:bg-canvas">Beranda</a>
                    <a href="{{ url('/simulasi') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-ink hover:bg-canvas">Simulasi</a>
                    <a href="{{ url('/#cara-kerja') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-ink hover:bg-canvas">Cara Kerja</a>
                    <div class="mt-2 grid grid-cols-2 gap-2">
                        <x-button variant="outline" size="sm" :href="url('/login')">Masuk</x-button>
                        <x-button variant="primary" size="sm" :href="url('/register')">Daftar</x-button>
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
                        <span class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-brand-yellow">
                            <span class="h-3.5 w-3.5 rounded-full bg-brand-yellow"></span>
                        </span>
                        <span class="font-display text-lg font-semibold text-brand-yellow">Gadai-In</span>
                    </div>
                    <p class="max-w-sm font-sans text-sm leading-relaxed text-white/65">
                        Solusi gadai online yang transparan, aman, dan terpercaya untuk kebutuhan dana Anda. Simulasikan, ajukan, dan pantau dalam satu platform.
                    </p>
                    <div class="flex items-center gap-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/5 text-white/70">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v5c0 4.5-3 8.5-7 10-4-1.5-7-5.5-7-10V6l7-3z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 12l1.8 1.8 3.7-3.8" />
                            </svg>
                        </span>
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/5 text-white/70">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-2.2 0-4 1.1-4 2.5S9.8 13 12 13s4 1.1 4 2.5S14.2 18 12 18m0-10V6m0 12v-2" />
                                <circle cx="12" cy="12" r="9" />
                            </svg>
                        </span>
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/5 text-white/70">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </span>
                    </div>
                </div>

                <div>
                    <h2 class="font-display text-sm font-semibold text-white">Navigasi</h2>
                    <ul class="mt-4 space-y-2.5 font-sans text-sm text-white/65">
                        <li><a href="{{ url('/') }}" class="transition hover:text-brand-yellow">Beranda</a></li>
                        <li><a href="{{ url('/simulasi') }}" class="transition hover:text-brand-yellow">Simulasi Gadai</a></li>
                        <li><a href="{{ url('/#cara-kerja') }}" class="transition hover:text-brand-yellow">Cara Kerja</a></li>
                        <li><a href="{{ url('/login') }}" class="transition hover:text-brand-yellow">Masuk</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="font-display text-sm font-semibold text-white">Layanan</h2>
                    <ul class="mt-4 space-y-2.5 font-sans text-sm text-white/65">
                        <li><a href="{{ url('/simulasi') }}" class="transition hover:text-brand-yellow">Gadai Emas</a></li>
                        <li><a href="{{ url('/simulasi') }}" class="transition hover:text-brand-yellow">Gadai Elektronik</a></li>
                        <li><a href="{{ url('/simulasi') }}" class="transition hover:text-brand-yellow">Gadai Kendaraan</a></li>
                        <li><a href="{{ url('/register') }}" class="transition hover:text-brand-yellow">Daftar Nasabah</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="font-display text-sm font-semibold text-white">Hubungi Kami</h2>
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
                            <span>Senin–Sabtu, 08.00–17.00 WIB</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/10">
                <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-4 font-sans text-xs text-white/45 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
                    <p>&copy; {{ date('Y') }} Gadai-In. Seluruh hak cipta dilindungi.</p>
                    <div class="flex items-center gap-4">
                        <a href="{{ url('/') }}#cara-kerja" class="transition hover:text-brand-yellow">Kebijakan Privasi</a>
                        <a href="{{ url('/') }}#cara-kerja" class="transition hover:text-brand-yellow">Syarat &amp; Ketentuan</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
