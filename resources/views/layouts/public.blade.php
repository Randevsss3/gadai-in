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
            <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 py-10 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
                <div class="space-y-2">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full border-2 border-brand-yellow">
                            <span class="h-3 w-3 rounded-full bg-brand-yellow"></span>
                        </span>
                        <span class="font-display text-base font-semibold text-brand-yellow">Gadai-In</span>
                    </div>
                    <p class="max-w-sm text-sm text-white/70">
                        Solusi gadai online yang transparan, aman, dan terpercaya untuk kebutuhan dana Anda.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-white/70">
                    <a href="{{ url('/simulasi') }}" class="transition hover:text-brand-yellow">Simulasi</a>
                    <a href="{{ url('/#cara-kerja') }}" class="transition hover:text-brand-yellow">Cara Kerja</a>
                    <a href="{{ url('/login') }}" class="transition hover:text-brand-yellow">Masuk</a>
                </div>
            </div>
            <div class="border-t border-white/10">
                <p class="mx-auto max-w-7xl px-4 py-4 text-xs text-white/50 sm:px-6 lg:px-8">
                    &copy; {{ date('Y') }} Gadai-In. Seluruh hak cipta dilindungi.
                </p>
            </div>
        </footer>
    </div>
</body>
</html>
