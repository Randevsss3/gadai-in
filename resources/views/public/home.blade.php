@extends('layouts.public')

@section('title', 'Gadai-In — Gadai Online Cepat, Aman, dan Terpercaya')

@section('content')
    <section class="relative overflow-hidden bg-brand-navy">
        <div class="pointer-events-none absolute -right-24 -top-32 h-72 w-72 rounded-full bg-brand-yellow/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-40 -left-24 h-96 w-96 rounded-full bg-brand-orange/20 blur-3xl"></div>
        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-28 bg-[radial-gradient(ellipse_at_center,rgba(243,198,35,0.18),transparent_65%)]"></div>

        <div class="relative mx-auto grid max-w-7xl gap-14 px-4 pb-24 pt-14 sm:px-6 lg:grid-cols-[1.05fr_0.95fr] lg:items-center lg:px-8 lg:pb-32 lg:pt-20">
            <div>
                <!-- <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 font-sans text-xs font-semibold text-white/80">
                    <span class="h-2 w-2 rounded-full bg-brand-yellow"></span>
                    Layanan gadai resmi di outlet kami
                </span> -->

                <h1 class="mt-6 max-w-2xl font-display text-4xl font-bold leading-[1.12] tracking-tight text-[#F4F6FF] sm:text-5xl xl:text-[3.4rem]">
                    Solusi Cepat, <span class="text-brand-yellow">Aman</span> dan <span class="text-brand-yellow">Terpercaya</span>
                </h1>

                <p class="mt-5 max-w-xl font-sans text-base leading-relaxed text-white/70 sm:text-lg">
                    Simulasikan taksiran barang berharga Anda, ajukan gadai secara online, dan pantau jatuh tempo dari satu tempat. Transparan sejak simulasi pertama.
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <x-button variant="primary" size="lg" :href="url('/simulasi')">
                        Ajukan Gadai Sekarang →
                    </x-button>
                    <a href="#cara-kerja" class="inline-flex h-12 items-center justify-center gap-2 rounded-xl border border-white/20 px-6 font-sans text-base font-semibold text-white transition hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/40">
                        Lihat Cara Kerja
                    </a>
                </div>

                <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-3 font-sans text-sm text-white/65">
                    <span class="inline-flex items-center gap-2">
                        <svg class="h-4 w-4 text-brand-yellow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Simulasi gratis
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <svg class="h-4 w-4 text-brand-yellow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Bunga transparan
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <svg class="h-4 w-4 text-brand-yellow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Dana cepat cair
                    </span>
                </div>
            </div>

            <div class="relative mx-auto w-full max-w-md lg:max-w-none">
                <div class="absolute -inset-3 rounded-[2rem] border border-white/10 bg-white/5"></div>
                <div class="relative rounded-[1.75rem] border border-white/10 bg-white/10 p-5 shadow-2xl backdrop-blur">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="font-sans text-xs font-semibold uppercase tracking-[0.18em] text-white/50">Simulasi cepat</p>
                            <p class="mt-1 font-display text-lg font-semibold text-white">Emas Perhiasan 10 gram</p>
                        </div>
                        <x-badge color="yellow" label="Gratis" />
                    </div>

                    <div class="mt-5 rounded-2xl bg-surface p-5 shadow-card">
                        <p class="font-sans text-xs font-medium text-muted">Estimasi pinjaman maksimal</p>
                        <p class="mt-1 font-mono text-3xl font-bold tabular-nums text-brand-navy">Rp 10.800.000</p>

                        <div class="mt-5 space-y-3 border-t border-line pt-4">
                            <div class="flex items-center justify-between gap-4">
                                <span class="font-sans text-sm text-muted">Nilai taksiran</span>
                                <span class="font-mono text-sm font-semibold tabular-nums text-ink">Rp 12.000.000</span>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <span class="font-sans text-sm text-muted">Bunga per bulan</span>
                                <span class="font-mono text-sm font-semibold tabular-nums text-ink">1,2%</span>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <span class="font-sans text-sm text-muted">Biaya admin</span>
                                <span class="font-mono text-sm font-semibold tabular-nums text-ink">Rp 50.000</span>
                            </div>
                        </div>

                        <x-button variant="primary" class="mt-5 w-full" :href="url('/simulasi')">
                            Hitung Nilai Barang Saya
                        </x-button>
                    </div>

                    <p class="mt-4 text-center font-sans text-xs text-white/55">
                        Hasil dapat berbeda setelah verifikasi petugas.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="relative z-10 -mt-10 lg:-mt-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-4 md:grid-cols-3">
                <x-card class="h-full">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-orange/10 text-brand-orange">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </span>
                    <h2 class="mt-4 font-display text-lg font-semibold text-brand-navy">Proses Cepat</h2>
                    <p class="mt-2 font-sans text-sm leading-relaxed text-muted">
                        Simulasi dalam hitungan detik, pengajuan online, dan pencairan setelah verifikasi petugas.
                    </p>
                </x-card>

                <x-card class="h-full">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-navy/10 text-brand-navy">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v5c0 4.5-3 8.5-7 10-4-1.5-7-5.5-7-10V6l7-3z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 12l1.8 1.8 3.7-3.8" />
                        </svg>
                    </span>
                    <h2 class="mt-4 font-display text-lg font-semibold text-brand-navy">Aman &amp; Terpercaya</h2>
                    <p class="mt-2 font-sans text-sm leading-relaxed text-muted">
                        Barang jaminan tercatat rapi, nilai taksiran jelas, dan setiap transaksi memiliki bukti gadai.
                    </p>
                </x-card>

                <x-card class="h-full">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-yellow/25 text-ink">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-2.2 0-4 1.1-4 2.5S9.8 13 12 13s4 1.1 4 2.5S14.2 18 12 18m0-10V6m0 12v-2" />
                            <circle cx="12" cy="12" r="9" />
                        </svg>
                    </span>
                    <h2 class="mt-4 font-display text-lg font-semibold text-brand-navy">Bunga Kompetitif</h2>
                    <p class="mt-2 font-sans text-sm leading-relaxed text-muted">
                        Bunga flat 1,2% per bulan dengan biaya administrasi tetap yang tertera sejak awal.
                    </p>
                </x-card>
            </div>
        </div>
    </section>

    <section id="cara-kerja" class="py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="font-sans text-xs font-bold uppercase tracking-[0.2em] text-brand-orange">Cara Kerja</span>
                <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-ink sm:text-4xl">
                    Empat langkah, dana lebih cepat
                </h2>
                <p class="mt-3 font-sans text-base leading-relaxed text-muted">
                    Mulai dari simulasi taksiran sampai pencairan. Semua langkah dirancang sederhana dan transparan.
                </p>
            </div>

            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @php
                    $steps = [
                        ['title' => 'Simulasikan Barang', 'desc' => 'Pilih kategori, isi berat atau harga pasar, lalu lihat estimasi pinjaman maksimal.'],
                        ['title' => 'Ajukan Gadai', 'desc' => 'Daftar akun nasabah, isi data barang, dan unggah foto kondisi barang.'],
                        ['title' => 'Verifikasi Petugas', 'desc' => 'Petugas memeriksa fisik barang dan menetapkan nilai taksiran final.'],
                        ['title' => 'Dana Cair', 'desc' => 'Setujui hasil taksiran, terima dana, dan pantau jatuh tempo di dashboard.'],
                    ];
                @endphp

                @foreach ($steps as $step)
                    <x-card class="relative h-full">
                        <span class="font-mono text-xs font-bold tabular-nums text-brand-orange">0{{ $loop->iteration }}</span>
                        <h3 class="mt-3 font-display text-base font-semibold text-brand-navy">{{ $step['title'] }}</h3>
                        <p class="mt-2 font-sans text-sm leading-relaxed text-muted">{{ $step['desc'] }}</p>
                        @unless ($loop->last)
                            <span class="absolute right-4 top-6 hidden text-brand-yellow lg:block" aria-hidden="true">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-5-5l5 5-5 5" />
                                </svg>
                            </span>
                        @endunless
                    </x-card>
                @endforeach
            </div>
        </div>
    </section>

    <section class="border-y border-line bg-white/60 py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div class="max-w-2xl">
                    <span class="font-sans text-xs font-bold uppercase tracking-[0.2em] text-brand-orange">Kategori Barang</span>
                    <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-ink sm:text-4xl">
                        Barang berharga yang kami terima
                    </h2>
                    <p class="mt-3 font-sans text-base leading-relaxed text-muted">
                        Setiap kategori memiliki batas pinjaman (LTV) yang berbeda sesuai nilai dan risiko barang.
                    </p>
                </div>
                <x-button variant="outline" :href="url('/simulasi')">Coba Simulasi</x-button>
            </div>

            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @php
                    $categories = [
                        [
                            'name' => 'Emas Perhiasan',
                            'ltv' => '90%',
                            'desc' => 'Cincin, kalung, gelang, dan perhiasan emas dengan kadar 16K–24K.',
                            'icon' => 'M12 3l3.5 4.5L12 21 8.5 7.5 12 3z M4 7.5h16',
                        ],
                        [
                            'name' => 'Logam Mulia',
                            'ltv' => '92%',
                            'desc' => 'Emas batangan bersertifikat dengan berat dan kadar yang jelas.',
                            'icon' => 'M4 8l4-4h8l4 4v8l-4 4H8l-4-4V8z M4 8h16M8 20l4-12 4 12',
                        ],
                        [
                            'name' => 'Elektronik',
                            'ltv' => '70%',
                            'desc' => 'Laptop, ponsel, kamera, dan perangkat elektronik layak pakai.',
                            'icon' => 'M4 5h16v11H4zM2 19h20M9 16v3m6-3v3',
                        ],
                        [
                            'name' => 'Kendaraan',
                            'ltv' => '75%',
                            'desc' => 'Mobil dan sepeda motor dengan dokumen kepemilikan lengkap.',
                            'icon' => 'M5 16l1.5-5.5A2 2 0 018.4 9h7.2a2 2 0 011.9 1.5L19 16M4 16h16v4H4zM7 20v2m10-2v2M7.5 16h9',
                        ],
                    ];
                @endphp

                @foreach ($categories as $category)
                    <x-card class="h-full">
                        <div class="flex items-start justify-between gap-3">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-canvas text-brand-navy">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $category['icon'] }}" />
                                </svg>
                            </span>
                            <x-badge color="navy" :label="'LTV '.$category['ltv']" />
                        </div>
                        <h3 class="mt-4 font-display text-base font-semibold text-brand-navy">{{ $category['name'] }}</h3>
                        <p class="mt-2 font-sans text-sm leading-relaxed text-muted">{{ $category['desc'] }}</p>
                    </x-card>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-20 sm:py-24">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-2 lg:items-center lg:px-8">
            <div>
                <span class="font-sans text-xs font-bold uppercase tracking-[0.2em] text-brand-orange">Ringkasan Bunga</span>
                <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-ink sm:text-4xl">
                    Biaya yang jelas sejak awal
                </h2>
                <p class="mt-3 font-sans text-base leading-relaxed text-muted">
                    Kami memakai bunga flat per bulan dan biaya administrasi tetap. Tidak ada biaya tersembunyi yang mengubah total tagihan Anda.
                </p>

                <div class="mt-8 space-y-4">
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-orange/10 text-brand-orange">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <p class="font-sans text-sm leading-relaxed text-ink">
                            Bunga <span class="font-mono font-semibold tabular-nums">1,2%</span> per bulan dari pokok pinjaman.
                        </p>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-orange/10 text-brand-orange">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <p class="font-sans text-sm leading-relaxed text-ink">
                            Biaya admin <span class="font-mono font-semibold tabular-nums">Rp 50.000</span>, dipotong saat pencairan.
                        </p>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-orange/10 text-brand-orange">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <p class="font-sans text-sm leading-relaxed text-ink">
                            Tenor fleksibel <span class="font-mono font-semibold tabular-nums">1–6 bulan</span> sesuai kemampuan bayar.
                        </p>
                    </div>
                </div>
            </div>

            <x-card padding="none" class="overflow-hidden">
                <div class="flex items-center justify-between gap-3 bg-brand-navy px-6 py-5 text-white">
                    <div>
                        <p class="font-sans text-xs font-medium text-white/60">Contoh pinjaman</p>
                        <p class="mt-1 font-mono text-xl font-bold tabular-nums text-brand-yellow">Rp 5.000.000</p>
                    </div>
                    <x-badge color="yellow" label="Bunga flat" />
                </div>

                <div class="divide-y divide-line">
                    <div class="flex items-center justify-between gap-4 px-6 py-4">
                        <span class="font-sans text-sm text-muted">Tenor 1 bulan</span>
                        <span class="font-mono text-sm font-semibold tabular-nums text-ink">Bunga Rp 60.000</span>
                    </div>
                    <div class="flex items-center justify-between gap-4 px-6 py-4">
                        <span class="font-sans text-sm text-muted">Tenor 3 bulan</span>
                        <span class="font-mono text-sm font-semibold tabular-nums text-ink">Bunga Rp 180.000</span>
                    </div>
                    <div class="flex items-center justify-between gap-4 px-6 py-4">
                        <span class="font-sans text-sm text-muted">Tenor 6 bulan</span>
                        <span class="font-mono text-sm font-semibold tabular-nums text-ink">Bunga Rp 360.000</span>
                    </div>
                    <div class="flex items-center justify-between gap-4 bg-canvas px-6 py-4">
                        <span class="font-sans text-sm font-semibold text-ink">Total tagihan 6 bulan</span>
                        <span class="font-mono text-base font-bold tabular-nums text-brand-navy">Rp 5.360.000</span>
                    </div>
                </div>

                <div class="border-t border-line px-6 py-5">
                    <x-button variant="primary" class="w-full" :href="url('/simulasi')">
                        Hitung dengan Barang Saya
                    </x-button>
                </div>
            </x-card>
        </div>
    </section>

    <section class="border-t border-line bg-white/60 py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-[0.85fr_1.15fr] lg:items-start">
                <div>
                    <span class="font-sans text-xs font-bold uppercase tracking-[0.2em] text-brand-orange">FAQ</span>
                    <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-ink sm:text-4xl">
                        Pertanyaan yang sering diajukan
                    </h2>
                    <p class="mt-3 font-sans text-base leading-relaxed text-muted">
                        Belum menemukan jawaban? Hubungi petugas kami melalui kanal yang tersedia di footer.
                    </p>
                    <x-button variant="outline" class="mt-6" :href="url('/simulasi')">Mulai Simulasi</x-button>
                </div>

                <div class="space-y-3" x-data="{ open: 1 }">
                    @php
                        $faqs = [
                            ['q' => 'Apa saja barang yang bisa digadaikan?', 'a' => 'Emas perhiasan, logam mulia, elektronik, dan kendaraan dengan dokumen kepemilikan yang jelas. Barang akan diperiksa kondisi dan keasliannya oleh petugas sebelum disetujui.'],
                            ['q' => 'Bagaimana cara menghitung taksiran?', 'a' => 'Untuk emas, taksiran dihitung dari berat, kadar karat, dan harga emas 24K per gram. Untuk barang non-emas, taksiran dihitung dari perkiraan harga pasar setelah faktor penyusutan. Nilai pinjaman maksimal mengikuti LTV kategori.'],
                            ['q' => 'Berapa lama proses pencairan?', 'a' => 'Pengajuan online dapat diverifikasi pada hari yang sama saat jam operasional. Setelah petugas menyetujui taksiran final, dana dicairkan sesuai metode yang tersedia di cabang.'],
                            ['q' => 'Apakah data dan barang saya aman?', 'a' => 'Data pengajuan disimpan pada sistem internal dan hanya diakses oleh petugas yang berwenang. Barang jaminan dicatat lengkap dengan foto dan Surat Bukti Gadai.'],
                            ['q' => 'Bagaimana jika saya terlambat menebus?', 'a' => 'Akan dikenakan denda harian sesuai ketentuan yang berlaku. Rincian denda dan total tagihan dapat dilihat pada halaman detail transaksi di dashboard nasabah.'],
                        ];
                    @endphp

                    @foreach ($faqs as $index => $faq)
                        <div class="overflow-hidden rounded-2xl border border-line bg-surface shadow-card">
                            <button
                                type="button"
                                class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-sans text-sm font-semibold text-ink transition hover:bg-canvas"
                                x-on:click="open = open === {{ $index }} ? null : {{ $index }}"
                                :aria-expanded="open === {{ $index }}"
                            >
                                <span>{{ $faq['q'] }}</span>
                                <span class="shrink-0 text-brand-orange transition" :class="open === {{ $index }} ? 'rotate-45' : ''" aria-hidden="true">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                                    </svg>
                                </span>
                            </button>
                            <div x-show="open === {{ $index }}" x-cloak x-transition class="border-t border-line px-5 py-4">
                                <p class="font-sans text-sm leading-relaxed text-muted">{{ $faq['a'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="pb-20 pt-4 sm:pb-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-[2rem] bg-brand-navy px-6 py-12 shadow-sidebar sm:px-10 lg:px-14">
                <div class="pointer-events-none absolute -right-20 -top-24 h-64 w-64 rounded-full bg-brand-yellow/20 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-28 left-1/3 h-64 w-64 rounded-full bg-brand-orange/20 blur-3xl"></div>

                <div class="relative flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
                    <div class="max-w-2xl">
                        <h2 class="font-display text-3xl font-bold tracking-tight text-white sm:text-4xl">
                            Siap tahu nilai barang Anda?
                        </h2>
                        <p class="mt-3 font-sans text-base leading-relaxed text-white/70">
                            Coba simulasi gratis sekarang. Tidak perlu daftar untuk melihat estimasi pinjaman maksimal.
                        </p>
                    </div>
                    <x-button variant="primary" size="lg" class="shrink-0" :href="url('/simulasi')">
                        Ajukan Gadai Sekarang →
                    </x-button>
                </div>
            </div>
        </div>
    </section>
@endsection
