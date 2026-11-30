@extends('layouts.admin')

@section('title', 'Pengaturan Data Master')
@section('breadcrumb', 'Panel Admin / Pengaturan')

@section('content')
    @php
        $formatRp = fn ($value) => 'Rp '.number_format((int) $value, 0, ',', '.');
    @endphp

    <div class="space-y-6">
        <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
            <div>
                <p class="font-sans text-xs font-semibold uppercase tracking-[0.16em] text-brand-orange">Konfigurasi perhitungan</p>
                <h1 class="mt-2 font-display text-2xl font-bold tracking-tight text-ink sm:text-3xl">Data Master &amp; Pengaturan</h1>
                <p class="mt-2 max-w-2xl font-sans text-sm leading-relaxed text-muted">
                    Atur harga emas, batas LTV per kategori, bunga, biaya admin, dan denda harian yang dipakai untuk simulasi dan transaksi baru.
                </p>
            </div>

            <x-badge color="navy" label="Hanya Admin" />
        </div>

        <form x-data x-on:submit.prevent class="space-y-6">
            <div class="grid gap-6 lg:grid-cols-2">
                <x-card padding="none">
                    <div class="border-b border-line px-6 py-5">
                        <h2 class="font-display text-lg font-semibold text-ink">Parameter Global</h2>
                        <p class="mt-1 font-sans text-sm text-muted">Nilai acuan yang dipakai di seluruh perhitungan.</p>
                    </div>

                    <div class="space-y-4 px-6 py-5">
                        <div>
                            <label for="gold_price" class="mb-1.5 block text-sm font-medium text-ink">Harga emas 24K per gram (Rp)</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center font-mono text-sm text-muted">Rp</span>
                                <input
                                    id="gold_price"
                                    name="gold_price_per_gram"
                                    type="number"
                                    min="0"
                                    step="1000"
                                    value="{{ $settings->gold_price_per_gram }}"
                                    class="block w-full rounded-xl border border-line bg-surface py-2.5 pl-10 pr-3.5 font-mono text-sm tabular-nums text-ink shadow-sm transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                                >
                            </div>
                            <p class="mt-1.5 font-sans text-xs text-muted">Nilai saat ini: <span class="font-mono tabular-nums text-ink">{{ $formatRp($settings->gold_price_per_gram) }}</span> / gram</p>
                        </div>

                        <div>
                            <label for="interest_rate" class="mb-1.5 block text-sm font-medium text-ink">Bunga per bulan (%)</label>
                            <div class="relative">
                                <input
                                    id="interest_rate"
                                    name="interest_rate_monthly"
                                    type="number"
                                    min="0"
                                    max="100"
                                    step="0.01"
                                    value="{{ $settings->interest_rate_monthly }}"
                                    class="block w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 pr-12 font-mono text-sm tabular-nums text-ink shadow-sm transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                                >
                                <span class="pointer-events-none absolute inset-y-0 right-3.5 flex items-center font-mono text-sm text-muted">%</span>
                            </div>
                            <p class="mt-1.5 font-sans text-xs text-muted">Bunga flat per bulan dari pokok pinjaman.</p>
                        </div>

                        <div>
                            <label for="admin_fee" class="mb-1.5 block text-sm font-medium text-ink">Biaya admin (Rp)</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center font-mono text-sm text-muted">Rp</span>
                                <input
                                    id="admin_fee"
                                    name="admin_fee"
                                    type="number"
                                    min="0"
                                    step="1000"
                                    value="{{ $settings->admin_fee }}"
                                    class="block w-full rounded-xl border border-line bg-surface py-2.5 pl-10 pr-3.5 font-mono text-sm tabular-nums text-ink shadow-sm transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                                >
                            </div>
                            <p class="mt-1.5 font-sans text-xs text-muted">Nominal tetap yang dipotong saat pencairan.</p>
                        </div>

                        <div>
                            <label for="late_fee" class="mb-1.5 block text-sm font-medium text-ink">Denda harian (%)</label>
                            <div class="relative">
                                <input
                                    id="late_fee"
                                    name="late_fee_daily"
                                    type="number"
                                    min="0"
                                    max="100"
                                    step="0.001"
                                    value="{{ $settings->late_fee_daily }}"
                                    class="block w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 pr-12 font-mono text-sm tabular-nums text-ink shadow-sm transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                                >
                                <span class="pointer-events-none absolute inset-y-0 right-3.5 flex items-center font-mono text-sm text-muted">%</span>
                            </div>
                            <p class="mt-1.5 font-sans text-xs text-muted">Dihitung dari sisa pokok tagihan, maksimal 30 hari keterlambatan.</p>
                        </div>
                    </div>
                </x-card>

                <x-card padding="none">
                    <div class="border-b border-line px-6 py-5">
                        <h2 class="font-display text-lg font-semibold text-ink">Persentase LTV per Kategori</h2>
                        <p class="mt-1 font-sans text-sm text-muted">Batas maksimal pinjaman terhadap nilai taksiran barang.</p>
                    </div>

                    <div class="space-y-4 px-6 py-5">
                        @foreach ($categories as $category)
                            <div class="flex items-center justify-between gap-4 rounded-xl border border-line bg-canvas/60 px-4 py-3">
                                <div class="min-w-0">
                                    <p class="font-sans text-sm font-medium text-ink">{{ $category->name }}</p>
                                    <p class="mt-0.5 font-sans text-xs text-muted">{{ $category->type === 'gold' ? 'Kategori emas' : 'Kategori umum' }}</p>
                                </div>
                                <div class="relative w-28 shrink-0">
                                    <input
                                        type="number"
                                        name="ltv[{{ $category->id }}]"
                                        min="1"
                                        max="95"
                                        step="1"
                                        value="{{ (int) $category->ltv_percent }}"
                                        aria-label="LTV {{ $category->name }}"
                                        class="block w-full rounded-xl border border-line bg-surface px-3 py-2 pr-8 text-right font-mono text-sm tabular-nums text-ink shadow-sm transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                                    >
                                    <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center font-mono text-sm text-muted">%</span>
                                </div>
                            </div>
                        @endforeach

                        <div class="rounded-xl border border-brand-yellow/40 bg-brand-yellow/10 px-4 py-3">
                            <p class="font-sans text-xs leading-relaxed text-muted">
                                Persentase LTV harus berada pada rentang <span class="font-mono tabular-nums text-ink">1%–95%</span>. Perubahan hanya berlaku untuk simulasi dan transaksi baru.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-2 border-t border-line px-6 py-5 sm:flex-row sm:justify-end">
                        <x-button variant="outline" type="reset">Reset</x-button>
                        <x-button variant="navy" type="submit">Simpan Pengaturan</x-button>
                    </div>
                </x-card>
            </div>
        </form>

        <div class="flex items-start gap-3 rounded-2xl border border-brand-navy/10 bg-brand-navy/5 p-4">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-navy/10 text-brand-navy">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </span>
            <p class="font-sans text-sm leading-relaxed text-muted">
                Perubahan pengaturan hanya berlaku untuk transaksi baru. Transaksi lama tetap memakai nilai bunga, biaya admin, dan denda yang tersimpan saat verifikasi.
            </p>
        </div>
    </div>
@endsection
