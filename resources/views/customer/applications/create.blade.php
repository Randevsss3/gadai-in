@extends('layouts.customer')

@section('title', 'Pengajuan Gadai')
@section('breadcrumb', 'Pengajuan / Baru')

@section('content')
    <div
        class="space-y-6"
        x-data="applicationForm({
            categories: @js($categories),
            initialCategoryId: {{ $categories[0]->id }},
        })"
    >
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="font-sans text-xs font-semibold uppercase tracking-[0.16em] text-brand-orange">Pengajuan baru</p>
                <h1 class="mt-2 font-display text-2xl font-bold tracking-tight text-ink sm:text-3xl">Ajukan Gadai Baru</h1>
                <p class="mt-2 max-w-2xl font-sans text-sm leading-relaxed text-muted">
                    Lengkapi empat langkah berikut. Isian Anda tersimpan selama berpindah langkah, tanpa memuat ulang halaman.
                </p>
            </div>
            <x-badge color="navy" label="Maks. 3 pengajuan aktif" class="self-start sm:self-auto" />
        </div>

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_320px] xl:items-start">
            <x-card padding="lg">
                <template x-if="submitted">
                    <div class="py-8 text-center sm:py-12">
                        <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-50 text-emerald-600">
                            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <h2 class="mt-5 font-display text-2xl font-bold tracking-tight text-ink">Pengajuan berhasil dikirim</h2>
                        <p class="mx-auto mt-2 max-w-md font-sans text-sm leading-relaxed text-muted">
                            Pengajuan <span class="font-semibold text-ink" x-text="itemName"></span> sekarang berstatus
                            <span class="font-semibold text-amber-700">Menunggu Verifikasi</span>. Petugas akan memeriksa kondisi barang dan menetapkan taksiran final.
                        </p>
                        <div class="mt-7 flex flex-col justify-center gap-3 sm:flex-row">
                            <x-button variant="primary" :href="url('/dashboard')">Kembali ke Dashboard</x-button>
                            <x-button variant="outline" :href="route('customer.transactions.show', $exampleTransactionCode)">Lihat Transaksi</x-button>
                        </div>
                    </div>
                </template>

                <div x-show="! submitted">
                    <x-stepper
                        :steps="['Data Barang', 'Foto Barang', 'Pinjaman & Tenor', 'Konfirmasi']"
                        :active="1"
                        :alpine="true"
                    />

                    <div class="mt-7 flex items-center justify-between gap-4 border-t border-line pt-4">
                        <p class="font-sans text-sm text-muted">
                            Langkah <span class="font-mono font-semibold tabular-nums text-ink" x-text="step"></span> dari
                            <span class="font-mono font-semibold tabular-nums text-ink">4</span>
                        </p>
                        <div class="flex items-center gap-3">
                            <div class="h-1.5 w-28 overflow-hidden rounded-full bg-line sm:w-40">
                                <div class="h-full rounded-full bg-brand-yellow transition-all duration-300" x-bind:style="'width: ' + (step / 4 * 100) + '%'"></div>
                            </div>
                            <span class="font-mono text-xs font-semibold tabular-nums text-muted" x-text="Math.round(step / 4 * 100) + '%'"></span>
                        </div>
                    </div>

                    <form class="mt-6" x-on:submit.prevent="submitApplication" novalidate>
                        <div x-show="error" x-cloak class="mb-5 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3">
                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M12 3l9 16H3L12 3z" />
                            </svg>
                            <p class="font-sans text-sm font-medium text-red-700" x-text="error"></p>
                        </div>

                        {{-- Step 1: Data Barang --}}
                        <section x-show="step === 1" x-transition.opacity>
                            <div class="flex items-start gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-navy font-mono text-sm font-bold text-brand-yellow">01</span>
                                <div>
                                    <h2 class="font-display text-lg font-semibold text-ink">Data barang</h2>
                                    <p class="mt-1 font-sans text-sm text-muted">Ceritakan barang yang akan Anda gadai agar petugas dapat menaksirnya.</p>
                                </div>
                            </div>

                            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="category" class="mb-1.5 block font-sans text-sm font-medium text-ink">
                                        Kategori barang <span class="text-brand-orange">*</span>
                                    </label>
                                    <select
                                        id="category"
                                        name="category"
                                        x-model.number="categoryId"
                                        class="block w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 font-sans text-sm text-ink shadow-sm transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                                    >
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    <p class="mt-1.5 font-sans text-xs text-muted">
                                        Batas pinjaman <span class="font-mono font-semibold tabular-nums text-brand-navy" x-text="category.ltv_percent + '%'"></span> dari nilai taksiran.
                                    </p>
                                </div>

                                <x-input
                                    name="item_name"
                                    label="Nama / merek barang"
                                    placeholder="Contoh: Logam Mulia Antam 10 gram"
                                    maxlength="100"
                                    x-model="itemName"
                                    required
                                />
                            </div>

                            <div class="mt-5">
                                <div class="mb-1.5 flex items-center justify-between gap-3">
                                    <label for="item_description" class="font-sans text-sm font-medium text-ink">
                                        Deskripsi kondisi <span class="text-brand-orange">*</span>
                                    </label>
                                    <span class="font-mono text-xs font-medium tabular-nums text-muted" x-text="description.length + ' / 500'"></span>
                                </div>
                                <textarea
                                    id="item_description"
                                    name="item_description"
                                    rows="4"
                                    maxlength="500"
                                    x-model="description"
                                    placeholder="Jelaskan kondisi fisik, kelengkapan surat, dan riwayat pemakaian barang."
                                    class="block w-full rounded-xl border border-line bg-surface px-3.5 py-3 font-sans text-sm text-ink shadow-sm transition placeholder:text-muted/60 focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                                ></textarea>
                                <p class="mt-1.5 font-sans text-xs text-muted">Maksimal 500 karakter. Semakin lengkap, semakin cepat proses verifikasi.</p>
                            </div>

                            <template x-if="isGold">
                                <div class="mt-5 grid gap-5 rounded-xl border border-line bg-canvas p-4 sm:grid-cols-2">
                                    <div>
                                        <label for="weight" class="mb-1.5 block font-sans text-sm font-medium text-ink">
                                            Berat emas <span class="text-brand-orange">*</span>
                                        </label>
                                        <div class="relative">
                                            <input
                                                id="weight"
                                                name="weight"
                                                type="number"
                                                min="0.1"
                                                max="1000"
                                                step="0.1"
                                                x-model.number="weight"
                                                placeholder="0.0"
                                                class="block w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 pr-16 font-mono text-sm tabular-nums text-ink shadow-sm transition placeholder:text-muted/60 focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                                            >
                                            <span class="pointer-events-none absolute inset-y-0 right-3.5 flex items-center font-mono text-xs font-semibold text-muted">gram</span>
                                        </div>
                                        <p class="mt-1.5 font-sans text-xs text-muted">Rentang 0,1–1.000 gram.</p>
                                    </div>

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
                                        <p class="mt-1.5 font-sans text-xs text-muted">Sesuaikan dengan kadar pada sertifikat atau cap barang.</p>
                                    </div>

                                    <div class="sm:col-span-2 flex items-center justify-between gap-3 rounded-lg bg-surface px-3.5 py-2.5">
                                        <span class="font-sans text-xs text-muted">Estimasi taksiran</span>
                                        <span class="font-mono text-sm font-semibold tabular-nums text-brand-navy" x-text="formatRp(appraisal)"></span>
                                    </div>
                                </div>
                            </template>

                            <template x-if="! isGold">
                                <div class="mt-5 rounded-xl border border-line bg-canvas p-4">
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
                                </div>
                            </template>
                        </section>

                        {{-- Step 2: Foto Barang --}}
                        <section x-show="step === 2" x-transition.opacity x-cloak>
                            <div class="flex items-start gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-navy font-mono text-sm font-bold text-brand-yellow">02</span>
                                <div>
                                    <h2 class="font-display text-lg font-semibold text-ink">Foto barang</h2>
                                    <p class="mt-1 font-sans text-sm text-muted">Unggah 1–3 foto yang jelas. Foto membantu petugas menaksir kondisi barang.</p>
                                </div>
                            </div>

                            <div class="mt-6">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="font-sans text-sm font-medium text-ink">Foto barang <span class="text-brand-orange">*</span></p>
                                    <span class="inline-flex items-center rounded-full border border-line bg-canvas px-2.5 py-1 font-mono text-xs font-semibold tabular-nums text-muted">
                                        <span x-text="photos.length">0</span><span class="ml-1">/ 3 foto</span>
                                    </span>
                                </div>

                                <div
                                    class="mt-3 flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-[#DDE3F0] bg-canvas px-6 py-10 text-center transition hover:border-[#EB8317] focus-within:border-[#EB8317] focus-within:ring-2 focus-within:ring-brand-orange/20 sm:py-12"
                                    x-bind:class="dragging ? 'border-brand-orange bg-brand-orange/5' : ''"
                                    x-on:click="$refs.photoInput.click()"
                                    x-on:dragover.prevent="dragging = true"
                                    x-on:dragleave.prevent="dragging = false"
                                    x-on:drop.prevent="dragging = false; handleFiles($event.dataTransfer.files)"
                                    role="button"
                                    tabindex="0"
                                    x-on:keydown.enter.prevent="$refs.photoInput.click()"
                                    x-on:keydown.space.prevent="$refs.photoInput.click()"
                                >
                                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-surface text-brand-navy shadow-card">
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5V6a1 1 0 011-1h9l3 3h4a1 1 0 011 1v7.5M3 16.5A2.5 2.5 0 005.5 19h13a2.5 2.5 0 002.5-2.5M3 16.5l4.5-4.5a1 1 0 011.4 0l3.1 3.1m0 0l1.5-1.5a1 1 0 011.4 0L21 16.5" />
                                        </svg>
                                    </span>
                                    <p class="mt-4 font-sans text-sm font-semibold text-ink">Tarik &amp; lepas foto di sini</p>
                                    <p class="mt-1 font-sans text-sm text-muted">atau <span class="font-semibold text-brand-orange">pilih file</span> dari perangkat Anda</p>
                                    <p class="mt-3 font-sans text-xs text-muted">JPG, PNG, atau WEBP · maksimal 2 MB per foto</p>
                                    <input
                                        x-ref="photoInput"
                                        type="file"
                                        accept="image/jpeg,image/png,image/webp"
                                        multiple
                                        class="sr-only"
                                        x-on:click.stop
                                        x-on:change="handleFiles($event.target.files)"
                                    >
                                </div>

                                <p x-show="photoError" x-cloak class="mt-2 font-sans text-xs font-medium text-red-600" x-text="photoError"></p>

                                <div class="mt-5 grid gap-4 sm:grid-cols-3" x-show="photos.length > 0" x-cloak>
                                    <template x-for="(photo, index) in photos" :key="photo.id">
                                        <div class="group relative overflow-hidden rounded-xl border border-line bg-surface shadow-card">
                                            <img :src="photo.url" :alt="'Pratinjau foto barang: ' + photo.name" class="aspect-square w-full object-cover">
                                            <button
                                                type="button"
                                                x-on:click="removePhoto(index)"
                                                class="absolute right-2 top-2 flex h-8 w-8 items-center justify-center rounded-full bg-ink/70 text-white opacity-100 backdrop-blur transition hover:bg-red-600 focus:opacity-100 sm:opacity-0 sm:group-hover:opacity-100"
                                                :aria-label="'Hapus foto ' + (index + 1)"
                                            >
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                            <p class="truncate px-3 py-2 font-sans text-xs text-muted" x-text="photo.name"></p>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </section>

                        {{-- Step 3: Pinjaman & Tenor --}}
                        <section x-show="step === 3" x-transition.opacity x-cloak>
                            <div class="flex items-start gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-navy font-mono text-sm font-bold text-brand-yellow">03</span>
                                <div>
                                    <h2 class="font-display text-lg font-semibold text-ink">Pinjaman &amp; tenor</h2>
                                    <p class="mt-1 font-sans text-sm text-muted">Pilih jangka waktu dan nominal pinjaman sesuai kebutuhan Anda.</p>
                                </div>
                            </div>

                            <div class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_300px] lg:items-start">
                                <div class="space-y-6">
                                    <div>
                                        <p class="font-sans text-sm font-medium text-ink">Tenor pinjaman <span class="text-brand-orange">*</span></p>
                                        <div class="mt-2 grid grid-cols-3 gap-3">
                                            <template x-for="month in tenors" :key="month">
                                                <label
                                                    class="cursor-pointer rounded-xl border p-4 text-center transition"
                                                    x-bind:class="tenor === month ? 'border-brand-orange bg-brand-orange/5 ring-2 ring-brand-orange/20' : 'border-line bg-surface hover:border-brand-navy/30'"
                                                >
                                                    <input type="radio" name="tenor" class="sr-only" x-model.number="tenor" :value="month">
                                                    <span class="block font-mono text-xl font-bold tabular-nums" x-bind:class="tenor === month ? 'text-brand-orange' : 'text-ink'" x-text="month"></span>
                                                    <span class="mt-0.5 block font-sans text-xs text-muted">bulan</span>
                                                </label>
                                            </template>
                                        </div>
                                    </div>

                                    <div>
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <label for="requested_loan" class="font-sans text-sm font-medium text-ink">
                                                Nominal pinjaman diminta <span class="text-brand-orange">*</span>
                                            </label>
                                            <button type="button" class="font-sans text-xs font-semibold text-brand-orange transition hover:text-brand-orange-hover" x-on:click="requestedLoan = maxLoan">
                                                Gunakan pinjaman maksimal
                                            </button>
                                        </div>
                                        <div class="relative mt-1.5">
                                            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center font-mono text-sm font-semibold text-muted">Rp</span>
                                            <input
                                                id="requested_loan"
                                                name="requested_loan"
                                                type="number"
                                                min="0"
                                                step="50000"
                                                x-model.number="requestedLoan"
                                                class="block w-full rounded-xl border bg-surface py-2.5 pl-12 pr-3.5 font-mono text-base font-semibold tabular-nums text-ink shadow-sm transition focus:outline-none focus:ring-2"
                                                x-bind:class="loanError ? 'border-red-300 focus:border-red-400 focus:ring-red-500/20' : 'border-line focus:border-brand-orange focus:ring-brand-orange/20'"
                                            >
                                        </div>
                                        <div class="mt-1.5 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                                            <p x-show="! loanError" class="font-sans text-xs text-muted">
                                                Maksimal <span class="font-mono font-semibold tabular-nums text-brand-navy" x-text="formatRp(maxLoan)"></span> untuk kategori ini.
                                            </p>
                                            <p x-show="loanError" x-cloak class="font-sans text-xs font-medium text-red-600" x-text="loanError"></p>
                                            <p class="font-sans text-xs text-muted">Kelipatan Rp 50.000.</p>
                                        </div>
                                    </div>

                                    <div class="rounded-xl border border-line bg-canvas p-4">
                                        <div class="flex items-start gap-3">
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-yellow/20 text-brand-navy">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-2.2 0-4 1.1-4 2.5S9.8 13 12 13s4 1.1 4 2.5S14.2 18 12 18m0-10V6m0 12v-2" />
                                                    <circle cx="12" cy="12" r="9" />
                                                </svg>
                                            </span>
                                            <div>
                                                <p class="font-sans text-sm font-semibold text-ink">Bunga flat <span class="font-mono tabular-nums">1,2%</span> per bulan</p>
                                                <p class="mt-1 font-sans text-xs leading-relaxed text-muted">
                                                    Bunga dihitung dari nominal pinjaman dikali tenor. Biaya admin Rp 50.000 dipotong saat pencairan.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="overflow-hidden rounded-2xl bg-brand-navy text-white shadow-sidebar">
                                    <div class="relative p-5">
                                        <div class="pointer-events-none absolute -right-10 -top-12 h-32 w-32 rounded-full bg-brand-yellow/15 blur-2xl"></div>
                                        <p class="relative font-sans text-xs font-semibold uppercase tracking-[0.14em] text-white/55">Ringkasan pinjaman</p>
                                        <p class="relative mt-2 font-mono text-2xl font-bold tabular-nums text-brand-yellow" x-text="formatRp(maxLoan)"></p>
                                        <p class="relative mt-1 font-sans text-xs text-white/55">Pinjaman maksimal</p>

                                        <div class="relative mt-5 space-y-2.5 border-t border-white/10 pt-4">
                                            <div class="flex items-center justify-between gap-3">
                                                <span class="font-sans text-xs text-white/65">Pinjaman diminta</span>
                                                <span class="font-mono text-xs font-semibold tabular-nums text-white" x-text="formatRp(requestedLoan)"></span>
                                            </div>
                                            <div class="flex items-center justify-between gap-3">
                                                <span class="font-sans text-xs text-white/65">Bunga <span x-text="tenor + ' bln'"></span></span>
                                                <span class="font-mono text-xs font-semibold tabular-nums text-white" x-text="formatRp(interest)"></span>
                                            </div>
                                            <div class="flex items-center justify-between gap-3">
                                                <span class="font-sans text-xs text-white/65">Biaya admin</span>
                                                <span class="font-mono text-xs font-semibold tabular-nums text-white" x-text="formatRp(adminFee)"></span>
                                            </div>
                                            <div class="flex items-center justify-between gap-3 border-t border-white/10 pt-2.5">
                                                <span class="font-sans text-xs font-semibold text-white">Uang diterima</span>
                                                <span class="font-mono text-sm font-bold tabular-nums text-brand-yellow" x-text="formatRp(netReceived)"></span>
                                            </div>
                                            <div class="flex items-center justify-between gap-3">
                                                <span class="font-sans text-xs text-white/65">Total tagihan</span>
                                                <span class="font-mono text-xs font-semibold tabular-nums text-white" x-text="formatRp(totalDue)"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="border-t border-white/10 bg-white/5 px-5 py-3">
                                        <p class="font-sans text-[11px] leading-relaxed text-white/50">
                                            Estimasi sebelum verifikasi petugas. Nilai final mengikuti hasil taksiran fisik.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </section>

                        {{-- Step 4: Konfirmasi --}}
                        <section x-show="step === 4" x-transition.opacity x-cloak>
                            <div class="flex items-start gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-navy font-mono text-sm font-bold text-brand-yellow">04</span>
                                <div>
                                    <h2 class="font-display text-lg font-semibold text-ink">Konfirmasi pengajuan</h2>
                                    <p class="mt-1 font-sans text-sm text-muted">Periksa kembali seluruh data sebelum mengirim pengajuan.</p>
                                </div>
                            </div>

                            <div class="mt-6 grid gap-5 lg:grid-cols-2">
                                <div class="rounded-xl border border-line bg-surface p-5">
                                    <div class="flex items-center justify-between gap-3">
                                        <h3 class="font-display text-sm font-semibold text-ink">Data barang</h3>
                                        <button type="button" class="font-sans text-xs font-semibold text-brand-orange hover:text-brand-orange-hover" x-on:click="step = 1">Ubah</button>
                                    </div>
                                    <dl class="mt-4 space-y-2.5 font-sans text-sm">
                                        <div class="flex items-start justify-between gap-4">
                                            <dt class="text-muted">Nama barang</dt>
                                            <dd class="text-right font-medium text-ink" x-text="itemName"></dd>
                                        </div>
                                        <div class="flex items-start justify-between gap-4">
                                            <dt class="text-muted">Kategori</dt>
                                            <dd class="text-right font-medium text-ink" x-text="category.name"></dd>
                                        </div>
                                        <div class="flex items-start justify-between gap-4">
                                            <dt class="text-muted">Kondisi</dt>
                                            <dd class="max-w-[60%] text-right text-ink" x-text="description"></dd>
                                        </div>
                                        <div class="flex items-start justify-between gap-4" x-show="isGold">
                                            <dt class="text-muted">Berat &amp; kadar</dt>
                                            <dd class="text-right font-mono font-medium tabular-nums text-ink">
                                                <span x-text="weight"></span> gram · <span x-text="karat + 'K'"></span>
                                            </dd>
                                        </div>
                                        <div class="flex items-start justify-between gap-4" x-show="! isGold">
                                            <dt class="text-muted">Harga pasar</dt>
                                            <dd class="text-right font-mono font-medium tabular-nums text-ink" x-text="formatRp(marketValue)"></dd>
                                        </div>
                                    </dl>
                                </div>

                                <div class="rounded-xl border border-line bg-surface p-5">
                                    <div class="flex items-center justify-between gap-3">
                                        <h3 class="font-display text-sm font-semibold text-ink">Pinjaman &amp; foto</h3>
                                        <button type="button" class="font-sans text-xs font-semibold text-brand-orange hover:text-brand-orange-hover" x-on:click="step = 3">Ubah</button>
                                    </div>
                                    <dl class="mt-4 space-y-2.5 font-sans text-sm">
                                        <div class="flex items-start justify-between gap-4">
                                            <dt class="text-muted">Nominal pinjaman</dt>
                                            <dd class="text-right font-mono font-semibold tabular-nums text-ink" x-text="formatRp(requestedLoan)"></dd>
                                        </div>
                                        <div class="flex items-start justify-between gap-4">
                                            <dt class="text-muted">Tenor</dt>
                                            <dd class="text-right font-mono font-medium tabular-nums text-ink"><span x-text="tenor"></span> bulan</dd>
                                        </div>
                                        <div class="flex items-start justify-between gap-4">
                                            <dt class="text-muted">Bunga</dt>
                                            <dd class="text-right font-mono font-medium tabular-nums text-ink" x-text="formatRp(interest)"></dd>
                                        </div>
                                        <div class="flex items-start justify-between gap-4">
                                            <dt class="text-muted">Uang diterima</dt>
                                            <dd class="text-right font-mono font-semibold tabular-nums text-emerald-700" x-text="formatRp(netReceived)"></dd>
                                        </div>
                                        <div class="flex items-start justify-between gap-4">
                                            <dt class="text-muted">Foto barang</dt>
                                            <dd class="text-right font-mono font-medium tabular-nums text-ink"><span x-text="photos.length"></span> foto</dd>
                                        </div>
                                    </dl>

                                    <div class="mt-4 flex gap-2" x-show="photos.length > 0">
                                        <template x-for="photo in photos" :key="'review-' + photo.id">
                                            <img :src="photo.url" :alt="'Foto ' + photo.name" class="h-14 w-14 rounded-lg border border-line object-cover">
                                        </template>
                                    </div>
                                </div>
                            </div>

                            <label class="mt-5 flex cursor-pointer items-start gap-3 rounded-xl border border-line bg-canvas p-4 transition hover:border-brand-navy/20">
                                <input
                                    type="checkbox"
                                    x-model="agree"
                                    class="mt-0.5 h-4 w-4 rounded border-line text-brand-orange focus:ring-brand-orange/30"
                                >
                                <span class="font-sans text-sm leading-relaxed text-ink">
                                    Saya menyatakan data yang diisi benar dan menyetujui
                                    <span class="font-semibold text-brand-navy">syarat &amp; ketentuan</span> Gadai-In, termasuk pemeriksaan fisik barang oleh petugas.
                                </span>
                            </label>
                            <p x-show="! agree" class="mt-2 font-sans text-xs text-muted">Centang persetujuan untuk mengaktifkan tombol kirim.</p>
                        </section>

                        <div class="mt-7 flex flex-col-reverse gap-3 border-t border-line pt-6 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex flex-col gap-3 sm:block">
                                <x-button x-show="step === 1" variant="outline" :href="url('/dashboard')">Batal</x-button>
                                <x-button x-show="step > 1" x-cloak variant="outline" x-on:click="prevStep()">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                                    </svg>
                                    Kembali
                                </x-button>
                            </div>

                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                                <p class="font-sans text-xs text-muted" x-show="step < 4" x-cloak>
                                    Langkah <span class="font-mono font-semibold tabular-nums text-ink" x-text="step"></span> dari 4
                                </p>
                                <x-button x-show="step < 4" x-cloak variant="primary" x-on:click="nextStep()">
                                    Lanjut
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                </x-button>
                                <x-button
                                    x-show="step === 4"
                                    x-cloak
                                    type="submit"
                                    variant="primary"
                                    x-bind:disabled="! agree"
                                >
                                    Kirim Pengajuan
                                </x-button>
                            </div>
                        </div>
                    </form>
                </div>
            </x-card>

            <aside class="hidden xl:block">
                <div class="sticky top-24 space-y-4">
                    <div class="overflow-hidden rounded-2xl bg-brand-navy text-white shadow-sidebar">
                        <div class="relative p-6">
                            <div class="pointer-events-none absolute -right-12 -top-16 h-36 w-36 rounded-full bg-brand-yellow/15 blur-2xl"></div>
                            <p class="relative font-sans text-xs font-semibold uppercase tracking-[0.16em] text-white/55">Estimasi pinjaman</p>
                            <p class="relative mt-2 font-mono text-3xl font-bold leading-tight tabular-nums text-brand-yellow" x-text="formatRp(maxLoan)"></p>
                            <p class="relative mt-1 font-sans text-xs text-white/55">
                                <span x-text="category.name"></span> · LTV <span x-text="category.ltv_percent + '%'"></span>
                            </p>

                            <div class="relative mt-5 space-y-2.5 border-t border-white/10 pt-4 font-sans text-xs">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-white/60">Nilai taksiran</span>
                                    <span class="font-mono font-semibold tabular-nums text-white" x-text="formatRp(appraisal)"></span>
                                </div>
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-white/60">Bunga mulai</span>
                                    <span class="font-mono font-semibold tabular-nums text-white">1,2% / bulan</span>
                                </div>
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-white/60">Biaya admin</span>
                                    <span class="font-mono font-semibold tabular-nums text-white">Rp 50.000</span>
                                </div>
                            </div>
                        </div>
                        <div class="border-t border-white/10 bg-white/5 px-6 py-3">
                            <p class="font-sans text-[11px] leading-relaxed text-white/50">Angka estimasi, bukan penawaran final. Taksiran final ditetapkan setelah pemeriksaan barang.</p>
                        </div>
                    </div>

                    <x-card>
                        <h2 class="font-display text-sm font-semibold text-brand-navy">Agar cepat disetujui</h2>
                        <ul class="mt-3 space-y-3">
                            @foreach ([
                                'Foto barang dari beberapa sisi dengan cahaya cukup.',
                                'Sertifikat, kotak, atau kelengkapan memperbesar taksiran.',
                                'Pastikan data rekening dan kontak aktif.',
                            ] as $tip)
                                <li class="flex items-start gap-2.5 font-sans text-xs leading-relaxed text-muted">
                                    <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-brand-orange" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>{{ $tip }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </x-card>
                </div>
            </aside>
        </div>
    </div>

    <script>
        function applicationForm({ categories, initialCategoryId }) {
            const rupiah = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0,
            });

            return {
                categories,
                categoryId: initialCategoryId,
                step: 1,
                tenors: [1, 2, 3, 4, 5, 6],
                itemName: '',
                description: '',
                weight: '',
                karat: 22,
                marketValue: '',
                tenor: 3,
                requestedLoan: 0,
                photos: [],
                agree: false,
                error: '',
                photoError: '',
                dragging: false,
                submitted: false,
                goldPrice: 1200000,
                interestRate: 1.2,
                adminFeeValue: 50000,

                get category() {
                    return this.categories.find((item) => Number(item.id) === Number(this.categoryId)) || this.categories[0];
                },

                get isGold() {
                    return this.category.type === 'gold';
                },

                get appraisal() {
                    if (this.isGold) {
                        const weight = Number(this.weight) || 0;
                        const karat = Number(this.karat) || 0;

                        return Math.round(weight * this.goldPrice * (karat / 24));
                    }

                    return Math.round((Number(this.marketValue) || 0) * 0.7);
                },

                get maxLoan() {
                    return Math.round(this.appraisal * (Number(this.category.ltv_percent) || 0) / 100);
                },

                get interest() {
                    return Math.round((Number(this.requestedLoan) || 0) * (this.interestRate / 100) * (Number(this.tenor) || 0));
                },

                get adminFee() {
                    return this.adminFeeValue;
                },

                get netReceived() {
                    return Math.max((Number(this.requestedLoan) || 0) - this.adminFee, 0);
                },

                get totalDue() {
                    return (Number(this.requestedLoan) || 0) + this.interest;
                },

                get loanError() {
                    const loan = Number(this.requestedLoan) || 0;

                    if (this.step !== 3 || loan <= 0) {
                        return '';
                    }

                    if (loan > this.maxLoan) {
                        return 'Nominal pinjaman melebihi batas maksimal ' + this.formatRp(this.maxLoan) + '.';
                    }

                    return '';
                },

                formatRp(value) {
                    return rupiah.format(Math.round(Number(value) || 0));
                },

                nextStep() {
                    if (! this.validateStep(this.step)) {
                        return;
                    }

                    this.error = '';

                    if (this.step === 2 && (! this.requestedLoan || this.requestedLoan > this.maxLoan)) {
                        this.requestedLoan = this.maxLoan;
                    }

                    this.step = Math.min(this.step + 1, 4);
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                },

                prevStep() {
                    this.error = '';
                    this.step = Math.max(this.step - 1, 1);
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                },

                validateStep(step) {
                    this.error = '';

                    if (step === 1) {
                        if (! this.itemName.trim()) {
                            this.error = 'Nama atau merek barang wajib diisi.';
                            return false;
                        }

                        if (! this.description.trim()) {
                            this.error = 'Deskripsi kondisi barang wajib diisi.';
                            return false;
                        }

                        if (this.description.length > 500) {
                            this.error = 'Deskripsi kondisi maksimal 500 karakter.';
                            return false;
                        }

                        if (this.isGold) {
                            const weight = Number(this.weight);

                            if (! weight || weight < 0.1 || weight > 1000) {
                                this.error = 'Berat emas harus antara 0,1 sampai 1.000 gram.';
                                return false;
                            }

                            if (! [16, 18, 22, 24].includes(Number(this.karat))) {
                                this.error = 'Pilih kadar karat emas yang sesuai.';
                                return false;
                            }
                        } else if (! Number(this.marketValue) || Number(this.marketValue) < 500000) {
                            this.error = 'Perkiraan harga pasar minimal Rp 500.000.';
                            return false;
                        }
                    }

                    if (step === 2 && this.photos.length < 1) {
                        this.error = 'Unggah minimal 1 foto barang.';
                        return false;
                    }

                    if (step === 3) {
                        if (! this.tenor) {
                            this.error = 'Pilih tenor pinjaman terlebih dahulu.';
                            return false;
                        }

                        if (! Number(this.requestedLoan) || Number(this.requestedLoan) <= 0) {
                            this.error = 'Nominal pinjaman wajib diisi.';
                            return false;
                        }

                        if (Number(this.requestedLoan) > this.maxLoan) {
                            this.error = 'Nominal pinjaman melebihi batas maksimal ' + this.formatRp(this.maxLoan) + '.';
                            return false;
                        }
                    }

                    if (step === 4 && ! this.agree) {
                        this.error = 'Centang persetujuan syarat dan ketentuan sebelum mengirim.';
                        return false;
                    }

                    return true;
                },

                handleFiles(fileList) {
                    this.photoError = '';
                    const incoming = Array.from(fileList || []);
                    const allowed = ['image/jpeg', 'image/png', 'image/webp'];

                    for (const file of incoming) {
                        if (this.photos.length >= 3) {
                            this.photoError = 'Maksimal 3 foto barang.';
                            break;
                        }

                        if (! allowed.includes(file.type)) {
                            this.photoError = 'Format foto harus JPG, PNG, atau WEBP.';
                            continue;
                        }

                        if (file.size > 2 * 1024 * 1024) {
                            this.photoError = 'Ukuran foto maksimal 2 MB per file.';
                            continue;
                        }

                        this.photos.push({
                            id: Date.now() + Math.random(),
                            name: file.name,
                            url: URL.createObjectURL(file),
                        });
                    }

                    if (this.$refs.photoInput) {
                        this.$refs.photoInput.value = '';
                    }
                },

                removePhoto(index) {
                    const photo = this.photos[index];

                    if (photo) {
                        URL.revokeObjectURL(photo.url);
                    }

                    this.photos.splice(index, 1);
                    this.photoError = '';
                },

                submitApplication() {
                    if (this.step < 4) {
                        this.nextStep();
                        return;
                    }

                    if (! this.validateStep(4)) {
                        return;
                    }

                    this.submitted = true;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                },
            };
        }
    </script>
@endsection
