@extends('layouts.admin')

@section('title', 'Preview Komponen')
@section('breadcrumb', 'Developer / UI Kit')

@section('content')
    <div class="space-y-8">
        <div class="rounded-2xl border border-line bg-surface p-6 shadow-card">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-display text-xl font-semibold text-ink">UI Kit Gadai-In</h2>
                    <p class="mt-1 max-w-2xl text-sm text-muted">
                        Halaman sementara untuk memeriksa token warna, tipografi, dan seluruh Blade component dasar.
                        Hapus rute ini sebelum rilis.
                    </p>
                </div>
                <x-badge color="orange">Sesi 1 — Fondasi UI</x-badge>
            </div>
        </div>

        <section class="space-y-3">
            <h3 class="font-display text-lg font-semibold text-ink">1. Token Warna</h3>
            @php
                $tokens = [
                    ['name' => 'brand-navy', 'hex' => '#10375C', 'class' => 'bg-brand-navy', 'note' => 'Hero, sidebar, tombol struktural'],
                    ['name' => 'brand-navy-active', 'hex' => '#1B4977', 'class' => 'bg-brand-navy-active', 'note' => 'Menu sidebar aktif'],
                    ['name' => 'brand-orange', 'hex' => '#EB8317', 'class' => 'bg-brand-orange', 'note' => 'CTA nasabah'],
                    ['name' => 'brand-yellow', 'hex' => '#F3C623', 'class' => 'bg-brand-yellow', 'note' => 'Aksen & highlight'],
                    ['name' => 'canvas', 'hex' => '#F4F6FF', 'class' => 'bg-canvas', 'note' => 'Background halaman'],
                    ['name' => 'surface', 'hex' => '#FFFFFF', 'class' => 'bg-surface', 'note' => 'Kartu & tabel'],
                    ['name' => 'ink', 'hex' => '#0B192C', 'class' => 'bg-ink', 'note' => 'Teks utama'],
                    ['name' => 'muted', 'hex' => '#596A80', 'class' => 'bg-muted', 'note' => 'Teks sekunder'],
                    ['name' => 'line', 'hex' => '#DDE3F0', 'class' => 'bg-line', 'note' => 'Border 1px'],
                ];
            @endphp
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                @foreach ($tokens as $token)
                    <div class="overflow-hidden rounded-xl border border-line bg-surface shadow-card">
                        <div class="h-16 {{ $token['class'] }}"></div>
                        <div class="p-3">
                            <p class="text-xs font-semibold text-ink">{{ $token['name'] }}</p>
                            <p class="font-mono text-[11px] tabular-nums text-muted">{{ $token['hex'] }}</p>
                            <p class="mt-1 text-[11px] leading-snug text-muted">{{ $token['note'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="space-y-3">
            <h3 class="font-display text-lg font-semibold text-ink">2. Tipografi</h3>
            <div class="grid gap-4 lg:grid-cols-3">
                <x-card>
                    <p class="text-xs font-semibold uppercase tracking-wide text-muted">font-display / Readex Pro</p>
                    <p class="mt-2 font-display text-3xl font-bold tracking-tight text-brand-navy">Solusi Cepat, Aman</p>
                    <p class="mt-1 font-display text-lg font-semibold text-ink">Judul Halaman Dashboard</p>
                </x-card>
                <x-card>
                    <p class="text-xs font-semibold uppercase tracking-wide text-muted">font-sans / Plus Jakarta Sans</p>
                    <p class="mt-2 text-sm leading-relaxed text-ink">
                        Paragraf, label formulir, navigasi, dan isi tabel memakai Plus Jakarta Sans agar nyaman dibaca.
                    </p>
                    <p class="mt-2 text-xs text-muted">Label sekunder dan keterangan bantuan.</p>
                </x-card>
                <x-card>
                    <p class="text-xs font-semibold uppercase tracking-wide text-muted">font-mono tabular-nums / JetBrains Mono</p>
                    <p class="mt-2 font-mono text-2xl font-bold tabular-nums text-ink">Rp 8.500.000</p>
                    <p class="mt-1 font-mono text-sm tabular-nums text-muted">GDI-20261130-0001</p>
                    <p class="mt-1 font-mono text-sm tabular-nums text-muted">1.2% / bulan · 10 gram · 02 Nov 2026</p>
                </x-card>
            </div>
        </section>

        <section class="space-y-3">
            <h3 class="font-display text-lg font-semibold text-ink">3. Button</h3>
            <x-card class="space-y-6">
                <div class="flex flex-wrap items-center gap-3">
                    <x-button variant="primary">Ajukan Gadai →</x-button>
                    <x-button variant="navy">Tambah Data</x-button>
                    <x-button variant="outline">Batal</x-button>
                    <x-button variant="ghost">Kembali</x-button>
                    <x-button variant="danger">Hapus</x-button>
                    <x-button variant="yellow">Premium</x-button>
                </div>
                <div class="flex flex-wrap items-end gap-3">
                    <x-button variant="primary" size="sm">Kecil</x-button>
                    <x-button variant="primary" size="md">Sedang</x-button>
                    <x-button variant="primary" size="lg">Besar</x-button>
                    <x-button variant="navy" disabled>Nonaktif</x-button>
                </div>
            </x-card>
        </section>

        <section class="space-y-3">
            <h3 class="font-display text-lg font-semibold text-ink">4. Badge Status</h3>
            <x-card class="flex flex-wrap items-center gap-2">
                <x-badge status="active" />
                <x-badge status="completed" />
                <x-badge status="pending" />
                <x-badge status="rejected" />
                <x-badge status="overdue" />
                <x-badge status="auction" />
                <x-badge status="premium" />
                <x-badge color="navy">Navy</x-badge>
                <x-badge color="orange">Oren</x-badge>
                <x-badge color="yellow">Kuning</x-badge>
                <x-badge color="neutral">Netral</x-badge>
            </x-card>
        </section>

        <section class="space-y-3">
            <h3 class="font-display text-lg font-semibold text-ink">5. Input</h3>
            <div class="grid gap-4 lg:grid-cols-2">
                <x-card class="space-y-4">
                    <x-input
                        name="name"
                        label="Nama lengkap"
                        placeholder="Masukkan nama sesuai KTP"
                        hint="Nama akan tampil pada dokumen transaksi."
                        required
                    />
                    <x-input
                        name="nik"
                        label="NIK"
                        placeholder="16 digit angka"
                        mono
                        hint="NIK bersifat unik dan tidak dapat diubah."
                    />
                    <x-input
                        name="phone"
                        label="No. HP"
                        placeholder="081234567890"
                        mono
                    />
                </x-card>
                <x-card class="space-y-4">
                    <x-input
                        name="loan_amount"
                        type="text"
                        label="Nominal pinjaman"
                        placeholder="0"
                        prefix="Rp"
                        mono
                        hint="Nominal tidak boleh melebihi batas maksimal."
                    />
                    <x-input
                        name="email"
                        type="email"
                        label="Email"
                        value="email-tidak-valid"
                        error="Format email tidak valid."
                    />
                    <x-input
                        name="password"
                        type="password"
                        label="Password"
                        placeholder="Minimal 8 karakter"
                        required
                    />
                </x-card>
            </div>
        </section>

        <section class="space-y-3">
            <h3 class="font-display text-lg font-semibold text-ink">6. Card</h3>
            <div class="grid gap-4 md:grid-cols-3">
                <x-card>
                    <p class="text-xs font-semibold uppercase tracking-wide text-muted">Pinjaman Aktif</p>
                    <p class="mt-2 font-mono text-2xl font-bold tabular-nums text-ink">2</p>
                    <p class="mt-1 text-xs text-muted">Transaksi berjalan</p>
                </x-card>
                <x-card>
                    <p class="text-xs font-semibold uppercase tracking-wide text-muted">Total Sisa Tagihan</p>
                    <p class="mt-2 font-mono text-2xl font-bold tabular-nums text-brand-navy">Rp 4.250.000</p>
                    <p class="mt-1 text-xs text-muted">Termasuk bunga berjalan</p>
                </x-card>
                <x-card class="border-brand-yellow/60 bg-brand-yellow/10">
                    <p class="text-xs font-semibold uppercase tracking-wide text-muted">Jatuh Tempo Terdekat</p>
                    <p class="mt-2 font-mono text-2xl font-bold tabular-nums text-ink">02 Des 2026</p>
                    <p class="mt-1 text-xs text-muted">Segera lakukan pembayaran</p>
                </x-card>
            </div>
        </section>

        <section class="space-y-3">
            <h3 class="font-display text-lg font-semibold text-ink">7. Stepper</h3>
            <x-card class="space-y-8">
                <div class="space-y-2">
                    <p class="text-xs font-semibold uppercase tracking-wide text-muted">Langkah aktif 2</p>
                    <x-stepper
                        :steps="['Data Barang', 'Foto Barang', 'Pinjaman & Tenor', 'Konfirmasi']"
                        :active="2"
                    />
                </div>
                <div class="space-y-2">
                    <p class="text-xs font-semibold uppercase tracking-wide text-muted">Langkah aktif 4</p>
                    <x-stepper
                        :steps="['Data Barang', 'Foto Barang', 'Pinjaman & Tenor', 'Konfirmasi']"
                        :active="4"
                    />
                </div>
            </x-card>
        </section>

        <section class="space-y-3">
            <h3 class="font-display text-lg font-semibold text-ink">8. Table</h3>
            <x-table :head="['Kode Transaksi', 'Nasabah', 'Barang', 'Pinjaman', 'Jatuh Tempo', 'Status']">
                <tr class="transition hover:bg-canvas/70">
                    <td class="px-4 py-3 font-mono text-sm tabular-nums text-ink">GDI-20261130-0001</td>
                    <td class="px-4 py-3 text-sm text-ink">Ana Wijaya</td>
                    <td class="px-4 py-3 text-sm text-muted">Emas Perhiasan 10 gram</td>
                    <td class="px-4 py-3 font-mono text-sm tabular-nums text-ink">Rp 9.000.000</td>
                    <td class="px-4 py-3 font-mono text-sm tabular-nums text-muted">02 Des 2026</td>
                    <td class="px-4 py-3"><x-badge status="active" /></td>
                </tr>
                <tr class="transition hover:bg-canvas/70">
                    <td class="px-4 py-3 font-mono text-sm tabular-nums text-ink">GDI-20261129-0007</td>
                    <td class="px-4 py-3 text-sm text-ink">Budi Santoso</td>
                    <td class="px-4 py-3 text-sm text-muted">Elektronik — Laptop</td>
                    <td class="px-4 py-3 font-mono text-sm tabular-nums text-ink">Rp 4.200.000</td>
                    <td class="px-4 py-3 font-mono text-sm tabular-nums text-muted">28 Des 2026</td>
                    <td class="px-4 py-3"><x-badge status="pending" /></td>
                </tr>
                <tr class="transition hover:bg-canvas/70">
                    <td class="px-4 py-3 font-mono text-sm tabular-nums text-ink">GDI-20261120-0012</td>
                    <td class="px-4 py-3 text-sm text-ink">Citra Lestari</td>
                    <td class="px-4 py-3 text-sm text-muted">Kendaraan — Motor</td>
                    <td class="px-4 py-3 font-mono text-sm tabular-nums text-ink">Rp 7.500.000</td>
                    <td class="px-4 py-3 font-mono text-sm tabular-nums text-muted">20 Nov 2026</td>
                    <td class="px-4 py-3"><x-badge status="overdue" /></td>
                </tr>
                <tr class="transition hover:bg-canvas/70">
                    <td class="px-4 py-3 font-mono text-sm tabular-nums text-ink">GDI-20261110-0004</td>
                    <td class="px-4 py-3 text-sm text-ink">Dedi Pratama</td>
                    <td class="px-4 py-3 text-sm text-muted">Logam Mulia 5 gram</td>
                    <td class="px-4 py-3 font-mono text-sm tabular-nums text-ink">Rp 5.520.000</td>
                    <td class="px-4 py-3 font-mono text-sm tabular-nums text-muted">10 Des 2026</td>
                    <td class="px-4 py-3"><x-badge status="completed" /></td>
                </tr>
            </x-table>
        </section>

        <section class="space-y-3">
            <h3 class="font-display text-lg font-semibold text-ink">9. Sidebar</h3>
            <div class="flex flex-col gap-4 xl:flex-row">
                <div class="overflow-hidden rounded-2xl border border-line shadow-card">
                    <x-sidebar variant="customer" static :active="'transactions'" class="h-[440px]" />
                </div>
                <div class="overflow-hidden rounded-2xl border border-line shadow-card">
                    <x-sidebar variant="admin" static :active="'transactions'" class="h-[520px]" />
                </div>
            </div>
        </section>

        <section class="space-y-3">
            <h3 class="font-display text-lg font-semibold text-ink">10. Uji Interaktivitas</h3>
            <x-card>
                <div x-data="{ count: 0 }" class="flex flex-wrap items-center gap-4">
                    <div>
                        <p class="text-sm font-medium text-ink">Uji Alpine.js</p>
                        <p class="text-xs text-muted">Klik tombol untuk memastikan Alpine berjalan melalui Vite.</p>
                    </div>
                    <div class="ml-auto flex items-center gap-3">
                        <span class="font-mono text-lg font-bold tabular-nums text-brand-navy" x-text="count"></span>
                        <x-button variant="navy" size="sm" x-on:click="count++">Tambah</x-button>
                    </div>
                </div>
            </x-card>
        </section>
    </div>
@endsection
