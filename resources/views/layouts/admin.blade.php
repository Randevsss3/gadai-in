<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard Admin') — Gadai-In</title>
    <link rel="icon" type="image/png" href="{{ asset('images/gadai-in-logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Readex+Pro:wght@500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas font-sans text-ink antialiased">
    <div class="min-h-screen bg-canvas" x-data="{ sidebarOpen: false }">
        <div
            x-show="sidebarOpen"
            x-cloak
            x-transition.opacity
            x-on:click="sidebarOpen = false"
            class="fixed inset-0 z-30 bg-ink/40 backdrop-blur-sm lg:hidden"
            aria-hidden="true"
        ></div>

        <x-sidebar variant="admin" :active="$active ?? 'dashboard'" :pending-count="$pendingCount ?? null" />

        <div class="lg:pl-64">
            <header class="sticky top-0 z-20 border-b border-line bg-canvas/90 backdrop-blur">
                <div class="flex h-16 items-center gap-3 px-4 sm:px-6 lg:px-8">
                    <button
                        type="button"
                        x-on:click="sidebarOpen = true"
                        class="rounded-lg p-2 text-brand-navy transition hover:bg-brand-navy/5 lg:hidden"
                        aria-label="Buka menu"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                        </svg>
                    </button>

                    <div class="min-w-0">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-muted">
                            @yield('breadcrumb', 'Panel Admin')
                        </p>
                        <h1 class="truncate font-display text-base font-semibold text-ink">
                            @yield('title', 'Dashboard Admin')
                        </h1>
                    </div>

                    <div class="ml-auto flex items-center gap-2">
                        <!-- <a href="{{ url('/') }}" class="hidden items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium text-muted transition hover:bg-brand-navy/5 hover:text-brand-navy sm:inline-flex">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Lihat Situs 
                        </a> -->
                        <button type="button" class="rounded-lg p-2 text-muted transition hover:bg-brand-navy/5 hover:text-brand-navy" aria-label="Notifikasi">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0" />
                            </svg>
                        </button>
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-navy font-display text-sm font-bold text-brand-yellow">
                            PG
                        </span>
                    </div>
                </div>
            </header>

            <main class="px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
