@extends('layouts.public')

@section('title', 'Gadai-In — Layanan Gadai Cepat, Aman, dan Terpercaya')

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
                    Solusi Dana Cepat, <span class="text-brand-yellow">Aman</span> dan <span class="text-brand-yellow">Terpercaya</span>
                </h1>

                <p class="mt-5 max-w-xl font-sans text-base leading-relaxed text-white/70 sm:text-lg">
                    Kunjungi outlet Gadai-In dengan membawa barang jaminan dan KTP Anda. Petugas kami menaksir secara transparan, menerbitkan Surat Gadai resmi, dan mencairkan dana di hari yang sama.
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <x-button variant="primary" size="lg" :href="url('/#hubungi-kami')">
                        Hubungi Admin →
                    </x-button>
                    <a href="#cara-kerja" class="inline-flex h-12 items-center justify-center gap-2 rounded-xl border border-white/20 px-6 font-sans text-base font-semibold text-white transition hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/40">
                        Lihat Alur Gadai
                    </a>
                </div>

                <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-3 font-sans text-sm text-white/65">
                    <span class="inline-flex items-center gap-2">
                        <svg class="h-4 w-4 text-brand-yellow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Taksiran transparan di tempat
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <svg class="h-4 w-4 text-brand-yellow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Simpan di brankas aman
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <svg class="h-4 w-4 text-brand-yellow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Dana langsung cair
                    </span>
                </div>
            </div>

            <div class="relative mx-auto w-full max-w-md lg:max-w-none">
                <div class="absolute -inset-3 rounded-[2rem] border border-white/10 bg-white/5"></div>
                <div class="relative rounded-[1.75rem] border border-white/10 bg-white/10 p-5 shadow-2xl backdrop-blur">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="font-sans text-xs font-semibold uppercase tracking-[0.18em] text-white/50">Info layanan outlet</p>
                            <p class="mt-1 font-display text-lg font-semibold text-white">Kantor Pusat Bandung</p>
                        </div>
                        <x-badge color="yellow" label="Buka Hari Ini" />
                    </div>

                    <div class="mt-5 rounded-2xl bg-surface p-5 shadow-card">
                        <p class="font-sans text-xs font-medium text-muted">Suku bunga flat mulai dari</p>
                        <p class="mt-1 font-mono text-3xl font-bold tabular-nums text-brand-navy">1,2% <span class="font-sans text-sm font-medium text-muted">/ bulan</span></p>

                        <div class="mt-5 space-y-3 border-t border-line pt-4">
                            <div class="flex items-center justify-between gap-4">
                                <span class="font-sans text-sm text-muted">Biaya administrasi</span>
                                <span class="font-mono text-sm font-semibold tabular-nums text-ink">Rp 50.000</span>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <span class="font-sans text-sm text-muted">Tenor pinjaman</span>
                                <span class="font-mono text-sm font-semibold tabular-nums text-ink">1 – 6 bulan</span>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <span class="font-sans text-sm text-muted">Jam operasional</span>
                                <span class="font-mono text-sm font-semibold tabular-nums text-ink">08.00 – 17.00 WIB</span>
                            </div>
                        </div>

                        <x-button variant="primary" class="mt-5 w-full" :href="url('/#hubungi-kami')">
                            Tanya Admin Sekarang
                        </x-button>
                    </div>

                    <p class="mt-4 text-center font-sans text-xs text-white/55">
                        Cukup bawa KTP asli dan barang jaminan ke outlet kami.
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
                    <h2 class="mt-4 font-display text-lg font-semibold text-brand-navy">Proses Cepat di Outlet</h2>
                    <p class="mt-2 font-sans text-sm leading-relaxed text-muted">
                        Isi formulir singkat di kantor, barang langsung ditaksir petugas, dan dana cair saat itu juga setelah disetujui.
                    </p>
                </x-card>

                <x-card class="h-full">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-navy/10 text-brand-navy">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v5c0 4.5-3 8.5-7 10-4-1.5-7-5.5-7-10V6l7-3z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 12l1.8 1.8 3.7-3.8" />
                        </svg>
                    </span>
                    <h2 class="mt-4 font-display text-lg font-semibold text-brand-navy">Brankas Aman &amp; Surat Resmi</h2>
                    <p class="mt-2 font-sans text-sm leading-relaxed text-muted">
                        Barang jaminan disimpan rapi di brankas khusus dengan kode penyimpanan dan dilengkapi Surat Gadai resmi.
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
                        Bunga flat 1,2% per bulan dengan biaya administrasi tetap yang dijelaskan sejak awal sebelum tanda tangan.
                    </p>
                </x-card>
            </div>
        </div>
    </section>

    <section id="cara-kerja" class="py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="font-sans text-xs font-bold uppercase tracking-[0.2em] text-brand-orange">Alur Gadai</span>
                <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-ink sm:text-4xl">
                    Empat langkah mudah di outlet
                </h2>
                <p class="mt-3 font-sans text-base leading-relaxed text-muted">
                    Seluruh proses pengajuan dilakukan langsung bersama petugas kami agar lebih cepat, jelas, dan aman.
                </p>
            </div>

            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @php
                    $steps = [
                        ['title' => 'Datang & Serahkan Berkas', 'desc' => 'Kunjungi outlet Gadai-In dengan membawa KTP asli, barang jaminan, dan isi formulir singkat.'],
                        ['title' => 'Taksir Barang', 'desc' => 'Petugas menginput data nasabah, memeriksa fisik barang, dan menyampaikan nilai taksiran.'],
                        ['title' => 'Surat Gadai & Cairkan Dana', 'desc' => 'Jika taksiran disetujui, Surat Gadai diterbitkan, dana cair, dan barang disimpan di brankas.'],
                        ['title' => 'Lunasi & Ambil Barang', 'desc' => 'Bayar angsuran atau pelunasan sebelum jatuh tempo di outlet, barang dikembalikan utuh.'],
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

    <section id="kategori" class="border-y border-line bg-white/60 py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div class="max-w-2xl">
                    <span class="font-sans text-xs font-bold uppercase tracking-[0.2em] text-brand-orange">Kategori Barang</span>
                    <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-ink sm:text-4xl">
                        Barang berharga yang kami terima
                    </h2>
                    <p class="mt-3 font-sans text-base leading-relaxed text-muted">
                        Setiap kategori memiliki batas pinjaman (LTV) sesuai nilai taksiran dan kondisi fisik barang.
                    </p>
                </div>
                <x-button variant="outline" :href="url('/#hubungi-kami')">Tanya Admin</x-button>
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
                <span class="font-sans text-xs font-bold uppercase tracking-[0.2em] text-brand-orange">Ringkasan Biaya</span>
                <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-ink sm:text-4xl">
                    Biaya yang jelas sejak awal
                </h2>
                <p class="mt-3 font-sans text-base leading-relaxed text-muted">
                    Kami memakai bunga flat per bulan dan biaya administrasi tetap. Rincian tagihan tercantum jelas pada Surat Gadai Anda.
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
                    <x-button variant="primary" class="w-full" :href="url('/#hubungi-kami')">
                        Konsultasi dengan Admin
                    </x-button>
                </div>
            </x-card>
        </div>
    </section>

    <section id="faq" class="border-t border-line bg-white/60 py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-[0.85fr_1.15fr] lg:items-start">
                <div>
                    <span class="font-sans text-xs font-bold uppercase tracking-[0.2em] text-brand-orange">FAQ</span>
                    <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-ink sm:text-4xl">
                        Pertanyaan yang sering diajukan
                    </h2>
                    <p class="mt-3 font-sans text-base leading-relaxed text-muted">
                        Masih ada yang ingin ditanyakan sebelum datang ke outlet? Hubungi admin kami melalui form kontak di bawah.
                    </p>
                    <x-button variant="outline" class="mt-6" :href="url('/#hubungi-kami')">Hubungi Admin</x-button>
                </div>

                <div class="space-y-3" x-data="{ open: 0 }">
                    @php
                        $faqs = [
                            ['q' => 'Apa saja syarat menggadaikan barang di Gadai-In?', 'a' => 'Cukup datang ke outlet membawa KTP asli yang masih berlaku, barang jaminan, serta kelengkapan surat/dokumen barang (jika ada) untuk mengisi formulir pengajuan bersama petugas.'],
                            ['q' => 'Apa saja barang yang bisa digadaikan?', 'a' => 'Emas perhiasan, logam mulia, elektronik, dan kendaraan dengan dokumen kepemilikan yang jelas. Petugas akan memeriksa fisik dan keaslian barang secara langsung di outlet.'],
                            ['q' => 'Berapa lama proses pencairan dana?', 'a' => 'Setelah petugas selesai menaksir dan Anda menyetujui nilai pinjaman, Surat Gadai langsung dicetak dan dana dicairkan pada hari yang sama secara tunai atau transfer.'],
                            ['q' => 'Apakah barang jaminan saya aman?', 'a' => 'Barang jaminan dicatat dalam sistem beserta nomor brankas dan foto kondisi, disimpan di brankas khusus kantor, dan dilindungi oleh Surat Gadai resmi.'],
                            ['q' => 'Bagaimana jika terlambat menebus melewati jatuh tempo?', 'a' => 'Pinjaman yang melewati jatuh tempo dikenakan denda harian sesuai ketentuan. Jika tidak dilunasi melewati masa tenggang, barang dapat masuk status siap lelang sesuai perjanjian pada Surat Gadai.'],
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

    <section id="hubungi-kami" class="py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-8 lg:grid-cols-[0.95fr_1.05fr] lg:items-start">
                <div class="relative overflow-hidden rounded-[2rem] bg-brand-navy p-8 text-white shadow-sidebar sm:p-10">
                    <div class="pointer-events-none absolute -right-16 -top-20 h-56 w-56 rounded-full bg-brand-yellow/20 blur-3xl"></div>
                    <div class="pointer-events-none absolute -bottom-24 -left-12 h-56 w-56 rounded-full bg-brand-orange/20 blur-3xl"></div>

                    <div class="relative space-y-6">
                        <div>
                            <span class="font-sans text-xs font-bold uppercase tracking-[0.2em] text-brand-yellow">Contact Us</span>
                            <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-white">
                                Hubungi Admin Gadai-In
                            </h2>
                            <p class="mt-3 font-sans text-sm leading-relaxed text-white/75">
                                Ingin tanya perkiraan taksiran, syarat berkas, atau jadwal kunjungan ke outlet? Hubungi admin kami langsung lewat WhatsApp, telepon, atau kirim pesan.
                            </p>
                        </div>

                        <dl class="space-y-4 border-t border-white/10 pt-6">
                            <div class="flex items-start gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10 text-brand-yellow">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h2l2 5-2 1a11 11 0 005 5l1-2 5 2v2a2 2 0 01-2 2A16 16 0 013 5z" />
                                    </svg>
                                </span>
                                <div>
                                    <dt class="font-sans text-xs font-semibold uppercase tracking-wide text-white/60">WhatsApp &amp; Telepon</dt>
                                    <dd class="mt-0.5 font-mono text-base font-semibold tabular-nums text-white">0812-3456-7890</dd>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10 text-brand-yellow">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16v12H4zM4 7l8 6 8-6" />
                                    </svg>
                                </span>
                                <div>
                                    <dt class="font-sans text-xs font-semibold uppercase tracking-wide text-white/60">Email Admin</dt>
                                    <dd class="mt-0.5 font-sans text-sm font-medium text-white">cs@gadai-in.id</dd>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10 text-brand-yellow">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.1 7-11a7 7 0 10-14 0c0 5.9 7 11 7 11z" />
                                        <circle cx="12" cy="10" r="2.5" />
                                    </svg>
                                </span>
                                <div>
                                    <dt class="font-sans text-xs font-semibold uppercase tracking-wide text-white/60">Alamat Outlet</dt>
                                    <dd class="mt-0.5 font-sans text-sm leading-relaxed text-white">
                                        Jl. Asia Afrika No. 1, Bandung<br>
                                        <span class="text-white/70">Senin – Sabtu, 08.00 – 17.00 WIB</span>
                                    </dd>
                                </div>
                            </div>
                        </dl>

                        <div class="pt-2">
                            <a
                                href="https://wa.me/6281234567890?text=Halo%20Admin%20Gadai-In%2C%20saya%20ingin%20bertanya%20tentang%20layanan%20gadai."
                                target="_blank"
                                rel="noopener"
                                class="inline-flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-brand-orange px-6 font-sans text-sm font-semibold text-white transition hover:bg-brand-orange-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-yellow"
                            >
                                Chat Admin via WhatsApp →
                            </a>
                        </div>
                    </div>
                </div>

                <x-card padding="lg">
                    <div
                        x-data="{
                            name: '',
                            phone: '',
                            category: 'Emas Perhiasan',
                            message: '',
                            sent: false,
                            submit() {
                                this.sent = true;
                            },
                            reset() {
                                this.name = '';
                                this.phone = '';
                                this.category = 'Emas Perhiasan';
                                this.message = '';
                                this.sent = false;
                            }
                        }"
                    >
                        <h3 class="font-display text-xl font-semibold text-ink">Kirim Pesan ke Admin</h3>
                        <p class="mt-1 font-sans text-sm text-muted">
                            Tulis pertanyaan Anda, admin kami akan menghubungi balik melalui WhatsApp atau telepon.
                        </p>

                        <div x-show="sent" x-cloak class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-5">
                            <p class="font-display text-base font-semibold text-emerald-800">Pesan berhasil dikirim</p>
                            <p class="mt-1 font-sans text-sm leading-relaxed text-emerald-700">
                                Terima kasih, <span class="font-semibold" x-text="name || 'Nasabah'"></span>. Admin Gadai-In akan segera menghubungi Anda di nomor
                                <span class="font-mono font-semibold tabular-nums" x-text="phone"></span> pada jam operasional.
                            </p>
                            <button
                                type="button"
                                x-on:click="reset()"
                                class="mt-4 inline-flex items-center rounded-lg border border-emerald-300 bg-white px-3.5 py-2 font-sans text-xs font-semibold text-emerald-800 transition hover:bg-emerald-100"
                            >
                                Kirim Pesan Lain
                            </button>
                        </div>

                        <form x-show="! sent" x-on:submit.prevent="submit()" class="mt-6 space-y-4">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <x-input
                                    name="contact_name"
                                    label="Nama lengkap"
                                    placeholder="Nama Anda"
                                    x-model="name"
                                    required
                                />
                                <x-input
                                    name="contact_phone"
                                    type="tel"
                                    label="No. WhatsApp / HP"
                                    placeholder="08xxxxxxxxxx"
                                    x-model="phone"
                                    mono
                                    required
                                />
                            </div>

                            <div>
                                <label for="contact_category" class="mb-1.5 block text-sm font-medium text-ink">
                                    Kategori barang yang ditanyakan
                                </label>
                                <select
                                    id="contact_category"
                                    name="contact_category"
                                    x-model="category"
                                    class="block w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 font-sans text-sm text-ink shadow-sm transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                                >
                                    <option value="Emas Perhiasan">Emas Perhiasan</option>
                                    <option value="Logam Mulia">Logam Mulia</option>
                                    <option value="Elektronik">Elektronik</option>
                                    <option value="Kendaraan">Kendaraan</option>
                                    <option value="Pertanyaan Umum">Pertanyaan Umum</option>
                                </select>
                            </div>

                            <div>
                                <label for="contact_message" class="mb-1.5 block text-sm font-medium text-ink">
                                    Pesan / pertanyaan <span class="text-brand-orange">*</span>
                                </label>
                                <textarea
                                    id="contact_message"
                                    name="contact_message"
                                    rows="4"
                                    x-model="message"
                                    required
                                    placeholder="Contoh: Halo admin, saya mau gadai emas 22K berat 5 gram, apa saja syarat yang perlu dibawa?"
                                    class="block w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 font-sans text-sm text-ink shadow-sm placeholder:text-muted/60 transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                                ></textarea>
                            </div>

                            <x-button variant="primary" type="submit" class="w-full">
                                Kirim Pesan ke Admin
                            </x-button>
                        </form>
                    </div>
                </x-card>
            </div>
        </div>
    </section>
@endsection
