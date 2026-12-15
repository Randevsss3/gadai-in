<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login Admin — Gadai-In</title>
    <link rel="icon" type="image/png" href="{{ asset('images/gadai-in-logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Readex+Pro:wght@500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas font-sans text-ink antialiased">
    <div class="relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-10 sm:px-6">
        <div class="pointer-events-none absolute -left-24 top-16 h-72 w-72 rounded-full bg-brand-navy/5 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-20 bottom-10 h-80 w-80 rounded-full bg-brand-yellow/20 blur-3xl" aria-hidden="true"></div>

        <div class="relative w-full max-w-md">
            <a href="{{ url('/') }}" class="mx-auto mb-6 flex w-fit items-center gap-2.5">
                <img
                    src="{{ asset('images/gadai-in-logo.png') }}"
                    alt="Logo Gadai-In"
                    class="h-11 w-11 rounded-xl bg-white p-0.5 object-contain shadow-sm ring-1 ring-line"
                >
                <span class="font-display text-xl font-semibold tracking-tight text-brand-navy">Gadai-In</span>
            </a>

            <div class="overflow-hidden rounded-2xl border border-line border-t-4 border-t-brand-yellow bg-surface shadow-card">
                <div class="p-7 sm:p-9">
                    <div class="text-center">
                        <!-- <p class="inline-flex items-center gap-1.5 rounded-full border border-brand-navy/15 bg-brand-navy/5 px-3 py-1 font-sans text-[11px] font-semibold uppercase tracking-[0.16em] text-brand-navy">
                            <span class="h-1.5 w-1.5 rounded-full bg-brand-yellow"></span>
                            Panel Admin
                        </p> -->
                        <h1 class="mt-4 font-display text-2xl font-bold tracking-tight text-ink">Login Admin</h1>
                        <p class="mt-2 font-sans text-sm leading-relaxed text-muted">
                            Masuk untuk mengelola data nasabah, taksiran barang, surat gadai, dan monitoring jatuh tempo.
                        </p>
                    </div>

                    <form
                        method="POST"
                        action="{{ url('/admin/login') }}"
                        onsubmit="event.preventDefault(); window.location.href='{{ url('/admin/dashboard') }}';"
                        class="mt-7 space-y-5"
                        x-data="{ showPassword: false }"
                    >
                        @csrf

                        <x-input
                            name="email"
                            type="email"
                            label="Email"
                            placeholder="admin@gadai-in.id"
                            autocomplete="username"
                            required
                            autofocus
                        />

                        <div>
                            <label for="admin_password" class="mb-1.5 block text-sm font-medium text-ink">
                                Password <span class="text-brand-orange">*</span>
                            </label>
                            <div class="relative">
                                <input
                                    id="admin_password"
                                    name="password"
                                    type="password"
                                    x-bind:type="showPassword ? 'text' : 'password'"
                                    placeholder="Masukkan password"
                                    autocomplete="current-password"
                                    required
                                    class="block w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 pr-11 font-sans text-sm text-ink shadow-sm placeholder:text-muted/60 transition focus:border-brand-navy focus:outline-none focus:ring-2 focus:ring-brand-navy/20"
                                >
                                <button
                                    type="button"
                                    x-on:click="showPassword = !showPassword"
                                    class="absolute inset-y-0 right-0 flex w-11 items-center justify-center text-muted transition hover:text-brand-navy"
                                    aria-label="Tampilkan atau sembunyikan password"
                                >
                                    <svg x-show="!showPassword" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z" />
                                        <circle cx="12" cy="12" r="2.5" />
                                    </svg>
                                    <svg x-show="showPassword" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.6 10.6a2 2 0 002.8 2.8M9.9 5.2A10.8 10.8 0 0112 5c6 0 9.5 6 9.5 6a16.6 16.6 0 01-2.3 3.1M6.1 6.1A16.7 16.7 0 002.5 11s3.5 6 9.5 6a10.6 10.6 0 004-.8" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-3">
                            <label for="remember" class="inline-flex items-center gap-2 font-sans text-sm text-muted">
                                <input id="remember" name="remember" type="checkbox" class="h-4 w-4 rounded border-line text-brand-navy focus:ring-brand-navy/30">
                                Ingat saya
                            </label>
                            <span class="font-sans text-xs text-muted">
                                Lupa password? Hubungi admin utama
                            </span>
                        </div>

                        <x-button variant="navy" type="submit" class="w-full">
                            Masuk ke Panel Admin
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m0 0l-6-6m6 6l-6 6" />
                            </svg>
                        </x-button>
                    </form>

                    <div class="mt-6 rounded-xl border border-line bg-canvas px-4 py-3">
                        <p class="font-sans text-xs font-semibold uppercase tracking-wide text-muted">Akun demo</p>
                        <p class="mt-1 font-mono text-xs tabular-nums text-ink">admin@gadai-in.id</p>
                        <p class="font-mono text-xs tabular-nums text-muted">password</p>
                    </div>
                </div>
            </div>

            <p class="mt-6 text-center font-sans text-xs text-muted">
                Khusus admin dan petugas Gadai-In.
                <a href="{{ url('/') }}" class="font-semibold text-brand-navy transition hover:text-brand-orange">Kembali ke beranda</a>
            </p>
        </div>
    </div>
</body>
</html>
