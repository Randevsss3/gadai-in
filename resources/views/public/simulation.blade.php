@extends('layouts.public')

@section('title', 'Simulasi Gadai — Gadai-In')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-16" x-data="simulation()">
        <div class="max-w-3xl">
            <nav class="flex items-center gap-2 font-sans text-xs font-medium text-muted" aria-label="Breadcrumb">
                <a href="{{ url('/') }}" class="transition hover:text-brand-navy">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-brand-navy">Simulasi Gadai</span>
            </nav>

            <div class="mt-5 flex flex-wrap items-center gap-3">
                <h1 class="font-display text-3xl font-bold tracking-tight text-ink sm:text-4xl">Simulasi Gadai</h1>
                <x-badge color="yellow" label="Gratis &amp; tanpa login" />
            </div>
            <p class="mt-3 max-w-2xl font-sans text-base leading-relaxed text-muted">
                Masukkan data barang Anda untuk melihat estimasi nilai taksiran, pinjaman maksimal, bunga, dan total tagihan. Hasil diperbarui otomatis saat input berubah.
            </p>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-2 lg:items-start">
            <x-card padding="lg">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="font-display text-xl font-semibold text-brand-navy">Data Barang</h2>
                        <p class="mt-1 font-sans text-sm text-muted">Isi sesuai kondisi barang Anda.</p>
                    </div>
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-canvas text-brand-navy">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h10M4 17h7" />
                        </svg>
                    </span>
                </div>

                <div class="mt-6 space-y-5">
                    <div>
                        <label for="category" class="mb-1.5 block font-sans text-sm font-medium text-ink">
                            Kategori barang <span class="text-brand-orange">*</span>
                        </label>
                        <select
                            id="category"
                            name="category"
                            x-model="category"
                            class="block w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 font-sans text-sm text-ink shadow-sm transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                        >
                            <option value="emas_perhiasan">Emas Perhiasan</option>
                            <option value="logam_mulia">Logam Mulia (Emas Batangan)</option>
                            <option value="elektronik">Elektronik</option>
                            <option value="kendaraan">Kendaraan</option>
                        </select>
                        <p class="mt-1.5 font-sans text-xs text-muted">
                            Batas pinjaman kategori ini:
                            <span class="font-mono font-semibold tabular-nums text-brand-navy" x-text="ltv + '%'"></span>
                        </p>
                    </div>

                    <template x-if="isGold">
                        <div class="grid gap-5 sm:grid-cols-2">
                            <x-input
                                name="weight"
                                label="Berat emas (gram)"
                                type="number"
                                min="0.1"
                                max="1000"
                                step="0.1"
                                mono
                                hint="Rentang 0,1–1.000 gram."
                                x-model.number="weight"
                            />

                            <div>
                                <label for="karat" class="mb-1.5 block font-sans text-sm font-medium text-ink">
                                    Kadar karat <span class="text-brand-orange">*</span>
                                </label>
                                <select
                                    id="karat"
                                    name="karat"
                                    x-model.number="karat"
                                    class="block w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 font-mono text-sm tabular-nums text-ink shadow-sm transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                                >
                                    <option value="24">24K</option>
                                    <option value="22">22K</option>
                                    <option value="18">18K</option>
                                    <option value="16">16K</option>
                                </select>
                                <p class="mt-1.5 font-sans text-xs text-muted">Semakin tinggi kadar, semakin tinggi taksiran.</p>
                            </div>
                        </div>
                    </template>

                    <template x-if="! isGold">
                        <x-input
                            name="market_value"
                            label="Perkiraan harga pasar"
                            type="number"
                            min="500000"
                            step="50000"
                            prefix="Rp"
                            mono
                            hint="Minimal Rp 500.000. Taksiran memakai faktor penyusutan 70%."
                            x-model.number="marketValue"
                        />
                    </template>

                    <div>
                        <label for="tenor" class="mb-1.5 block font-sans text-sm font-medium text-ink">
                            Tenor pinjaman <span class="text-brand-orange">*</span>
                        </label>
                        <select
                            id="tenor"
                            name="tenor"
                            x-model.number="tenor"
                            class="block w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 font-sans text-sm text-ink shadow-sm transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                        >
                            <option value="1">1 bulan</option>
                            <option value="2">2 bulan</option>
                            <option value="3">3 bulan</option>
                            <option value="4">4 bulan</option>
                            <option value="5">5 bulan</option>
                            <option value="6">6 bulan</option>
                        </select>
                        <p class="mt-1.5 font-sans text-xs text-muted">
                            Perkiraan jatuh tempo:
                            <span class="font-mono font-semibold tabular-nums text-brand-navy" x-text="dueDate"></span>
                        </p>
                    </div>
                </div>

                <div class="mt-6 rounded-xl border border-line bg-canvas p-4">
                    <p class="font-sans text-xs font-semibold uppercase tracking-wide text-muted">Parameter simulasi</p>
                    <div class="mt-3 grid gap-3 font-sans text-sm text-ink sm:grid-cols-2">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-muted">Harga emas 24K</span>
                            <span class="font-mono font-semibold tabular-nums">Rp 1.200.000/g</span>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-muted">Bunga per bulan</span>
                            <span class="font-mono font-semibold tabular-nums">1,2%</span>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-muted">Biaya admin</span>
                            <span class="font-mono font-semibold tabular-nums">Rp 50.000</span>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-muted">LTV kategori</span>
                            <span class="font-mono font-semibold tabular-nums" x-text="ltv + '%'"></span>
                        </div>
                    </div>
                </div>
            </x-card>

            <div class="lg:sticky lg:top-24">
                <div class="overflow-hidden rounded-2xl bg-brand-navy text-white shadow-sidebar">
                    <div class="relative overflow-hidden px-6 pb-6 pt-7 sm:px-8">
                        <div class="pointer-events-none absolute -right-16 -top-20 h-52 w-52 rounded-full bg-brand-yellow/15 blur-3xl"></div>
                        <div class="pointer-events-none absolute -bottom-24 -left-10 h-48 w-48 rounded-full bg-brand-orange/20 blur-3xl"></div>

                        <div class="relative flex items-center justify-between gap-3">
                            <p class="font-sans text-sm font-medium text-white/80">Estimasi pinjaman maksimal</p>
                            <x-badge color="yellow" label="Otomatis" />
                        </div>

                        <template x-if="isValid">
                            <div>
                                <p class="relative mt-2 font-mono text-3xl font-bold leading-tight tracking-tight text-[#F3C623] tabular-nums break-words" x-text="format(loan)"></p>
                                <p class="relative mt-2 font-sans text-sm text-white/60">
                                    Dana cair bersih setelah biaya admin:
                                    <span class="font-mono font-semibold tabular-nums text-white/90" x-text="format(netReceived)"></span>
                                </p>

                                <div class="relative mt-6 space-y-3 border-t border-white/10 pt-5">
                                    <div class="flex items-center justify-between gap-4">
                                        <span class="font-sans text-sm text-white/70">Nilai taksiran</span>
                                        <span class="font-mono text-sm font-semibold tabular-nums text-white" x-text="format(appraisal)"></span>
                                    </div>
                                    <div class="flex items-center justify-between gap-4">
                                        <span class="font-sans text-sm text-white/70">LTV <span x-text="ltv + '%'"></span></span>
                                        <span class="font-mono text-sm font-semibold tabular-nums text-white" x-text="format(loan)"></span>
                                    </div>
                                    <div class="flex items-center justify-between gap-4">
                                        <span class="font-sans text-sm text-white/70">Bunga <span x-text="tenor + ' bulan'"></span></span>
                                        <span class="font-mono text-sm font-semibold tabular-nums text-white" x-text="format(interest)"></span>
                                    </div>
                                    <div class="flex items-center justify-between gap-4">
                                        <span class="font-sans text-sm text-white/70">Biaya admin</span>
                                        <span class="font-mono text-sm font-semibold tabular-nums text-white" x-text="format(adminFee)"></span>
                                    </div>
                                    <div class="flex items-center justify-between gap-4">
                                        <span class="font-sans text-sm text-white/70">Jatuh tempo</span>
                                        <span class="font-mono text-sm font-semibold tabular-nums text-white" x-text="dueDate"></span>
                                    </div>
                                    <div class="flex items-center justify-between gap-4 border-t border-white/10 pt-3">
                                        <span class="font-sans text-sm font-semibold text-white">Total tagihan</span>
                                        <span class="font-mono text-base font-bold tabular-nums text-brand-yellow" x-text="format(totalDue)"></span>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <template x-if="! isValid">
                            <div class="relative mt-4 rounded-xl border border-red-300/40 bg-red-500/10 p-4">
                                <p class="font-sans text-sm font-semibold text-red-100">Periksa kembali input Anda</p>
                                <p class="mt-1 font-sans text-sm text-red-100/80" x-text="validationError"></p>
                            </div>
                        </template>

                        <div class="relative mt-6">
                            <x-button variant="primary" class="w-full" :href="url('/login')">
                                Ajukan Gadai Sekarang →
                            </x-button>
                            <p class="mt-3 text-center font-sans text-xs text-white/50">
                                Anda akan diarahkan ke halaman masuk untuk melanjutkan pengajuan.
                            </p>
                        </div>
                    </div>

                    <div class="border-t border-white/10 bg-white/5 px-6 py-4 sm:px-8">
                        <p class="font-sans text-xs leading-relaxed text-white/55">
                            Angka ini adalah estimasi. Nilai taksiran final ditetapkan petugas setelah pemeriksaan fisik barang.
                        </p>
                    </div>
                </div>

                <x-card class="mt-6">
                    <div class="flex items-start gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-orange/10 text-brand-orange">
                            <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M12 3l9 16H3L12 3z" />
                            </svg>
                        </span>
                        <div>
                            <h2 class="font-display text-sm font-semibold text-brand-navy">Cara kami menghitung</h2>
                            <p class="mt-1.5 font-sans text-xs leading-relaxed text-muted">
                                Taksiran emas = berat × harga emas 24K × (karat ÷ 24). Taksiran non-emas = harga pasar × 70%. Pinjaman maksimal = taksiran × LTV kategori. Bunga = pinjaman × 1,2% × tenor bulan.
                            </p>
                        </div>
                    </div>
                </x-card>
            </div>
        </div>

        <div class="mt-10 grid gap-4 md:grid-cols-3">
            <x-card>
                <p class="font-mono text-xs font-bold tabular-nums text-brand-orange">01</p>
                <h2 class="mt-2 font-display text-base font-semibold text-brand-navy">Simulasi tanpa komitmen</h2>
                <p class="mt-1.5 font-sans text-sm leading-relaxed text-muted">Anda dapat mencoba berbagai kategori dan tenor tanpa perlu membuat akun.</p>
            </x-card>
            <x-card>
                <p class="font-mono text-xs font-bold tabular-nums text-brand-orange">02</p>
                <h2 class="mt-2 font-display text-base font-semibold text-brand-navy">Nilai taksiran transparan</h2>
                <p class="mt-1.5 font-sans text-sm leading-relaxed text-muted">Rincian taksiran, LTV, bunga, biaya admin, dan total tagihan ditampilkan terbuka.</p>
            </x-card>
            <x-card>
                <p class="font-mono text-xs font-bold tabular-nums text-brand-orange">03</p>
                <h2 class="mt-2 font-display text-base font-semibold text-brand-navy">Lanjutkan saat yakin</h2>
                <p class="mt-1.5 font-sans text-sm leading-relaxed text-muted">Jika sudah sesuai, lanjutkan pengajuan online dan unggah foto barang Anda.</p>
            </x-card>
        </div>
    </section>

    <script>
        function simulation() {
            const rupiah = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0,
            });

            return {
                category: 'emas_perhiasan',
                weight: 10,
                karat: 24,
                marketValue: 5000000,
                tenor: 3,
                goldPrice: 1200000,
                interestRate: 1.2,
                adminFee: 50000,
                ltvMap: {
                    emas_perhiasan: 90,
                    logam_mulia: 92,
                    elektronik: 70,
                    kendaraan: 75,
                },

                get isGold() {
                    return this.category === 'emas_perhiasan' || this.category === 'logam_mulia';
                },

                get ltv() {
                    return this.ltvMap[this.category] ?? 0;
                },

                get appraisal() {
                    if (this.isGold) {
                        const weight = Number(this.weight) || 0;
                        const karat = Number(this.karat) || 0;

                        return weight * this.goldPrice * (karat / 24);
                    }

                    const marketValue = Number(this.marketValue) || 0;

                    return marketValue * 0.7;
                },

                get loan() {
                    return this.appraisal * (this.ltv / 100);
                },

                get interest() {
                    return this.loan * (this.interestRate / 100) * (Number(this.tenor) || 0);
                },

                get totalDue() {
                    return this.loan + this.interest;
                },

                get netReceived() {
                    return this.loan - this.adminFee;
                },

                get dueDate() {
                    const date = new Date();
                    date.setDate(date.getDate() + (Number(this.tenor) || 0) * 30);

                    return new Intl.DateTimeFormat('id-ID', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric',
                    }).format(date);
                },

                get validationError() {
                    if (this.isGold) {
                        const weight = Number(this.weight);

                        if (! weight || weight < 0.1 || weight > 1000) {
                            return 'Berat emas harus antara 0,1 sampai 1.000 gram.';
                        }

                        if (! Number(this.karat)) {
                            return 'Pilih kadar karat emas terlebih dahulu.';
                        }

                        return null;
                    }

                    const marketValue = Number(this.marketValue);

                    if (! marketValue || marketValue < 500000) {
                        return 'Perkiraan harga pasar minimal Rp 500.000.';
                    }

                    return null;
                },

                get isValid() {
                    return this.validationError === null;
                },

                format(value) {
                    return rupiah.format(Math.round(Number(value) || 0));
                },
            };
        }
    </script>
@endsection
