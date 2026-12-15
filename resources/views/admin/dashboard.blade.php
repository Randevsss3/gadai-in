@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('breadcrumb', 'Panel Admin / Dashboard')

@section('content')
    @php
        $months = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $formatDate = function ($value) use ($months) {
            if (! $value) {
                return '—';
            }

            $date = \Illuminate\Support\Carbon::parse($value);

            return $date->format('d').' '.$months[(int) $date->format('n')].' '.$date->format('Y');
        };
        $formatRp = fn ($value) => 'Rp '.number_format((int) $value, 0, ',', '.');
    @endphp

    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="font-sans text-xs font-semibold uppercase tracking-[0.16em] text-brand-orange">Ringkasan operasional</p>
                <h1 class="mt-2 font-display text-2xl font-bold tracking-tight text-ink sm:text-3xl">Dashboard Admin</h1>
                <p class="mt-2 max-w-2xl font-sans text-sm leading-relaxed text-muted">
                    Pantau data pelanggan, transaksi gadai, pendapatan, dan pinjaman yang perlu ditaksir atau melewati jatuh tempo.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <x-badge color="amber" :label="$pendingCount.' menunggu verifikasi'" />
                <x-button variant="navy" size="sm" :href="route('admin.transactions.index')">
                    Kelola Transaksi
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m0 0l-6-6m6 6l-6 6" />
                    </svg>
                </x-button>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <x-card padding="none" class="border-t-4 border-t-emerald-400">
                <div class="flex items-start justify-between gap-4 p-5">
                    <div>
                        <p class="font-sans text-xs font-semibold uppercase tracking-wide text-muted">Total Pelanggan</p>
                        <p class="mt-3 font-mono text-2xl font-bold tabular-nums text-ink">{{ number_format($totalCustomers, 0, ',', '.') }}</p>
                        <p class="mt-1 font-sans text-xs text-muted">Nasabah terdaftar di Gadai-In</p>
                    </div>
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m10-2.13a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </span>
                </div>
            </x-card>

            <x-card padding="none" class="border-t-4 border-t-brand-orange">
                <div class="flex items-start justify-between gap-4 p-5">
                    <div>
                        <p class="font-sans text-xs font-semibold uppercase tracking-wide text-muted">Total Transaksi</p>
                        <p class="mt-3 font-mono text-2xl font-bold tabular-nums text-ink">{{ number_format($totalTransactions, 0, ',', '.') }}</p>
                        <p class="mt-1 font-sans text-xs text-muted">Seluruh transaksi tercatat</p>
                    </div>
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-orange/10 text-brand-orange">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </span>
                </div>
            </x-card>

            <x-card padding="none" class="border-t-4 border-t-brand-yellow sm:col-span-2 xl:col-span-1">
                <div class="flex items-start justify-between gap-4 p-5">
                    <div>
                        <p class="font-sans text-xs font-semibold uppercase tracking-wide text-muted">Total Pendapatan</p>
                        <p class="mt-3 font-mono text-2xl font-bold tabular-nums text-ink">{{ $formatRp($totalRevenue) }}</p>
                        <p class="mt-1 font-sans text-xs text-muted">Bunga, biaya admin, dan denda</p>
                    </div>
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-yellow/25 text-brand-navy">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-2.2 0-4 1.1-4 2.5S9.8 13 12 13s4 1.1 4 2.5S14.2 18 12 18m0-10V6m0 12v-2" />
                            <circle cx="12" cy="12" r="9" />
                        </svg>
                    </span>
                </div>
            </x-card>
        </div>

        <x-card padding="none">
            <div class="flex flex-col gap-3 border-b border-line p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-display text-lg font-semibold text-ink">Tren Transaksi</h2>
                    <p class="mt-1 font-sans text-sm text-muted">Jumlah transaksi 6 bulan terakhir.</p>
                </div>
                <div class="flex items-center gap-4">
                    <span class="inline-flex items-center gap-2 font-sans text-xs text-muted">
                        <span class="h-2.5 w-2.5 rounded-full bg-brand-navy"></span>
                        Jumlah transaksi
                    </span>
                    <span class="inline-flex items-center gap-2 font-sans text-xs text-muted">
                        <span class="h-2.5 w-2.5 rounded-full bg-brand-yellow ring-2 ring-white"></span>
                        Titik data
                    </span>
                </div>
            </div>
            <div class="relative h-72 w-full p-4 sm:h-80 sm:p-6">
                <canvas id="transactionTrendChart" aria-label="Grafik tren jumlah transaksi 6 bulan terakhir" role="img"></canvas>
            </div>
        </x-card>

        <section class="space-y-3">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="font-display text-lg font-semibold text-ink">Perlu Perhatian Admin</h2>
                    <p class="mt-1 font-sans text-sm text-muted">Daftar transaksi menunggu taksiran final atau melewati jatuh tempo.</p>
                </div>
                <a href="{{ route('admin.transactions.index') }}" class="inline-flex items-center gap-1.5 font-sans text-sm font-semibold text-brand-navy transition hover:text-brand-orange">
                    Lihat semua transaksi
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>

            <x-table :head="['Kode Transaksi', 'Nasabah', 'Barang', 'Pinjaman', 'Diajukan', 'Status', '']">
                @forelse ($recentPending as $transaction)
                    <tr class="transition hover:bg-canvas/70">
                        <td class="whitespace-nowrap px-4 py-4">
                            <a href="{{ route('admin.transactions.show', $transaction->code) }}" class="font-mono text-xs font-semibold tabular-nums text-brand-navy transition hover:text-brand-orange">
                                {{ $transaction->code }}
                            </a>
                        </td>
                        <td class="whitespace-nowrap px-4 py-4">
                            <p class="font-sans text-sm font-medium text-ink">{{ $transaction->user->name }}</p>
                            <p class="mt-0.5 font-mono text-[11px] tabular-nums text-muted">{{ $transaction->user->phone }}</p>
                        </td>
                        <td class="min-w-[180px] px-4 py-4">
                            <p class="whitespace-nowrap font-sans text-sm text-ink">{{ $transaction->item_name }}</p>
                            <p class="mt-0.5 whitespace-nowrap font-sans text-xs text-muted">{{ $transaction->category->name }}</p>
                        </td>
                        <td class="whitespace-nowrap px-4 py-4 text-right">
                            <p class="font-mono text-sm font-semibold tabular-nums text-ink">{{ $formatRp($transaction->loan_amount) }}</p>
                        </td>
                        <td class="whitespace-nowrap px-4 py-4">
                            <p class="font-mono text-xs tabular-nums text-ink">{{ $formatDate($transaction->created_at) }}</p>
                        </td>
                        <td class="whitespace-nowrap px-4 py-4">
                            <x-badge :status="$transaction->status" />
                        </td>
                        <td class="whitespace-nowrap px-4 py-4 text-right">
                            <a
                                href="{{ route('admin.transactions.show', $transaction->code) }}"
                                class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-line bg-surface px-3 font-sans text-xs font-semibold text-brand-navy transition hover:border-brand-navy/30 hover:bg-canvas"
                            >
                                {{ $transaction->status === 'pending' ? 'Taksir' : 'Tindak Lanjut' }}
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m0 0l-6-6m6 6l-6 6" />
                                </svg>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center">
                            <p class="font-sans text-sm font-medium text-ink">Tidak ada pengajuan menunggu verifikasi</p>
                            <p class="mt-1 font-sans text-xs text-muted">Semua pengajuan sudah diproses petugas.</p>
                        </td>
                    </tr>
                @endforelse
            </x-table>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById('transactionTrendChart');

            if (! canvas || typeof Chart === 'undefined') {
                return;
            }

            const context = canvas.getContext('2d');
            const gradient = context.createLinearGradient(0, 0, 0, 320);
            gradient.addColorStop(0, 'rgba(16, 55, 92, 0.18)');
            gradient.addColorStop(1, 'rgba(16, 55, 92, 0)');

            new Chart(context, {
                type: 'line',
                data: {
                    labels: @json($chartLabels),
                    datasets: [{
                        label: 'Jumlah transaksi',
                        data: @json($chartCounts),
                        borderColor: '#10375C',
                        backgroundColor: gradient,
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.38,
                        pointBackgroundColor: '#F3C623',
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        intersect: false,
                        mode: 'index',
                    },
                    plugins: {
                        legend: {
                            display: false,
                        },
                        tooltip: {
                            backgroundColor: '#10375C',
                            padding: 12,
                            displayColors: false,
                            titleFont: {
                                family: '"Plus Jakarta Sans", sans-serif',
                                weight: '600',
                            },
                            bodyFont: {
                                family: '"JetBrains Mono", monospace',
                                weight: '600',
                            },
                            callbacks: {
                                label: function (item) {
                                    return item.parsed.y + ' transaksi';
                                },
                            },
                        },
                    },
                    scales: {
                        x: {
                            border: {
                                display: false,
                            },
                            grid: {
                                display: false,
                            },
                            ticks: {
                                color: '#596A80',
                                font: {
                                    family: '"Plus Jakarta Sans", sans-serif',
                                    size: 11,
                                },
                            },
                        },
                        y: {
                            beginAtZero: true,
                            border: {
                                display: false,
                            },
                            grid: {
                                color: 'rgba(221, 227, 240, 0.8)',
                            },
                            ticks: {
                                precision: 0,
                                stepSize: 1,
                                color: '#596A80',
                                font: {
                                    family: '"JetBrains Mono", monospace',
                                    size: 11,
                                },
                            },
                        },
                    },
                },
            });
        });
    </script>
@endpush
