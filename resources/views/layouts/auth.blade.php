<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Masuk — Gadai-In')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Readex+Pro:wght@500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas font-sans text-ink antialiased">
    <div class="grid min-h-screen lg:grid-cols-[1.05fr_0.95fr]">
        <aside class="relative hidden overflow-hidden bg-brand-navy px-10 py-12 text-white lg:flex lg:flex-col xl:px-14">
            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-brand-yellow/15 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-20 h-96 w-96 rounded-full bg-brand-orange/20 blur-3xl"></div>
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-40 bg-[radial-gradient(ellipse_at_center,rgba(243,198,35,0.14),transparent_65%)]"></div>

            <a href="{{ url('/') }}" class="relative flex items-center gap-2.5">
                <span class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-brand-yellow">
                    <span class="h-4 w-4 rounded-full bg-brand-yellow"></span>
                </span>
                <span class="font-display text-xl font-semibold tracking-tight text-brand-yellow">Gadai-In</span>
            </a>

            <div class="relative my-auto max-w-lg py-12">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 font-sans text-xs font-semibold text-white/75">
                    <span class="h-2 w-2 rounded-full bg-brand-yellow"></span>
                    Portal Nasabah
                </span>

                <h2 class="mt-6 font-display text-4xl font-bold leading-tight tracking-tight text-[#F4F6FF] xl:text-[2.75rem]">
                    Gadai lebih tenang, <span class="text-brand-yellow">dana lebih cepat</span>.
                </h2>
                <p class="mt-4 max-w-md font-sans text-base leading-relaxed text-white/65">
                    Kelola pengajuan, pantau nilai taksiran, dan lihat jatuh tempo pinjaman Anda dalam satu dashboard.
                </p>

                <div class="mt-9 space-y-4">
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-yellow text-brand-navy">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <p class="font-sans text-sm leading-relaxed text-white/75">Simulasi taksiran transparan sebelum mengajukan.</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-yellow text-brand-navy">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <p class="font-sans text-sm leading-relaxed text-white/75">Pengajuan online dengan unggah foto barang.</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-yellow text-brand-navy">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <p class="font-sans text-sm leading-relaxed text-white/75">Pengingat jatuh tempo dan rincian tebusan yang jelas.</p>
                    </div>
                </div>
            </div>

            <div class="relative rounded-2xl border border-white/10 bg-white/5 p-5">
                <p class="font-sans text-sm leading-relaxed text-white/75">
                    “Simulasinya mudah dipahami. Saya tahu perkiraan dana dan bunga sebelum datang ke cabang.”
                </p>
                <p class="mt-3 font-sans text-xs font-semibold text-brand-yellow">Ana — Nasabah Gadai-In</p>
            </div>
        </aside>

        <main class="flex min-h-screen items-center justify-center bg-canvas px-4 py-10 sm:px-8">
            <div class="w-full max-w-md">
                <a href="{{ url('/') }}" class="mb-6 flex items-center justify-center gap-2.5 lg:hidden">
                    <span class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-brand-navy">
                        <span class="h-4 w-4 rounded-full bg-brand-orange"></span>
                    </span>
                    <span class="font-display text-xl font-semibold tracking-tight text-brand-navy">Gadai-In</span>
                </a>

                <div class="rounded-2xl border border-line bg-surface p-6 shadow-card sm:p-8">
                    @yield('content')
                </div>

                <p class="mt-6 text-center font-sans text-xs text-muted">
                    &copy; {{ date('Y') }} Gadai-In. Seluruh hak cipta dilindungi.
                </p>
            </div>
        </main>
    </div>
</body>
</html>
