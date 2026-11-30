@extends('layouts.customer')

@section('title', 'Dashboard Pelanggan')
@section('breadcrumb', 'Portal Nasabah / Dashboard')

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
        $firstName = explode(' ', trim($user->name))[0];
        $nearestLabel = $nearestDue ? $formatDate($nearestDue->due_date) : null;
        $dueCaption = null;

        if ($daysToDue !== null) {
            $dueCaption = $daysToDue < 0
                ? 'Terlambat '.abs($daysToDue).' hari'
                : ($daysToDue === 0 ? 'Jatuh tempo hari ini' : ($daysToDue === 1 ? 'Jatuh tempo besok' : 'Dalam '.$daysToDue.' hari'));
        }
    @endphp

    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="font-sans text-xs font-semibold uppercase tracking-[0.16em] text-brand-orange">Portal nasabah</p>
                <h1 class="mt-2 font-display text-2xl font-bold tracking-tight text-ink sm:text-3xl">Halo, {{ $firstName }}!</h1>
                <p class="mt-2 max-w-2xl font-sans text-sm leading-relaxed text-muted">
                    Berikut ringkasan pinjaman, jatuh tempo, dan riwayat transaksi Anda. Semua dalam satu tempat.
                </p>
            </div>
            <div class="flex items-center gap-2">
                <x-button variant="outline" size="sm" :href="url('/simulasi')">Hitung Taksiran</x-button>
                <x-button variant="primary" size="sm" :href="url('/pengajuan/baru')" class="sm:hidden">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                    </svg>
                    Ajukan Gadai
                </x-button>
            </div>
        </div>

        @if ($daysToDue !== null && $daysToDue <= 7)
            <div class="flex flex-col gap-4 rounded-2xl border border-amber-200 bg-amber-50 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-start gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 4.2L2.8 17.3A1.8 1.8 0 004.4 20h15.2a1.8 1.8 0 001.6-2.7L13.7 4.2a1.9 1.9 0 00-3.4 0z" />
                        </svg>
                    </span>
                    <div>
                        <p class="font-sans text-sm font-semibold text-amber-900">Jatuh tempo sudah dekat</p>
                        <p class="mt-1 font-sans text-sm leading-relaxed text-amber-800">
                            Transaksi <span class="font-mono text-xs font-semibold tabular-nums">{{ $nearestDue->code }}</span>
                            jatuh tempo pada <span class="font-mono text-xs font-semibold tabular-nums">{{ $nearestLabel }}</span>.
                            Siapkan dana agar tidak terkena denda keterlambatan.
                        </p>
                    </div>
                </div>
                <x-button variant="navy" size="sm" :href="route('customer.transactions.show', $nearestDue->code)">Lihat Transaksi</x-button>
            </div>
        @endif

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <x-card padding="none">
                <div class="flex items-start justify-between gap-4 p-5">
                    <div>
                        <p class="font-sans text-xs font-semibold uppercase tracking-wide text-muted">Pinjaman Aktif</p>
                        <p class="mt-3 font-mono text-2xl font-bold tabular-nums text-ink">
                            {{ $activeCount }} <span class="font-sans text-sm font-medium text-muted">transaksi</span>
                        </p>
                        <p class="mt-1 font-sans text-xs text-muted">Sedang berjalan saat ini</p>
                    </div>
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M3 12h18M3 17h18M7 7v10M17 7v10" />
                        </svg>
                    </span>
                </div>
            </x-card>

            <x-card padding="none">
                <div class="flex items-start justify-between gap-4 p-5">
                    <div>
                        <p class="font-sans text-xs font-semibold uppercase tracking-wide text-muted">Total Sisa Tagihan</p>
                        <p class="mt-3 font-mono text-2xl font-bold tabular-nums text-ink">{{ $formatRp($totalRemaining) }}</p>
                        <p class="mt-1 font-sans text-xs text-muted">Pokok, bunga, dan biaya berjalan</p>
                    </div>
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-orange/10 text-brand-orange">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-2.2 0-4 1.1-4 2.5S9.8 13 12 13s4 1.1 4 2.5S14.2 18 12 18m0-10V6m0 12v-2" />
                            <circle cx="12" cy="12" r="9" />
                        </svg>
                    </span>
                </div>
            </x-card>

            <x-card padding="none" class="sm:col-span-2 xl:col-span-1">
                <div class="flex items-start justify-between gap-4 p-5">
                    <div>
                        <p class="font-sans text-xs font-semibold uppercase tracking-wide text-muted">Jatuh Tempo Terdekat</p>
                        <p class="mt-3 font-mono text-2xl font-bold tabular-nums text-ink">{{ $nearestLabel ?? '—' }}</p>
                        <p class="mt-1 font-sans text-xs {{ $dueCaption === 'Jatuh tempo hari ini' ? 'font-semibold text-amber-700' : 'text-muted' }}">
                            {{ $dueCaption ?? 'Tidak ada tagihan aktif' }}
                        </p>
                    </div>
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-yellow/20 text-brand-navy">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="16" rx="2" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 3v4M8 3v4M3 10h18M8 14h.01M12 14h.01M16 14h.01M8 17h.01M12 17h.01" />
                        </svg>
                    </span>
                </div>
            </x-card>
        </div>

        <section id="transaksi" class="space-y-4" x-data="{ statusFilter: 'all', statusCounts: @js($transactions->countBy('status')) }">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="font-display text-xl font-semibold text-ink">Transaksi Saya</h2>
                    <p class="mt-1 font-sans text-sm text-muted">Pantau status pengajuan dan pinjaman yang sedang berjalan.</p>
                </div>

                <div class="flex items-center gap-2">
                    <label for="status_filter" class="sr-only">Filter status transaksi</label>
                    <div class="relative">
                        <select
                            id="status_filter"
                            x-model="statusFilter"
                            class="block w-full appearance-none rounded-xl border border-line bg-surface py-2 pl-3.5 pr-9 font-sans text-sm font-medium text-ink shadow-sm transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20 sm:w-52"
                        >
                            <option value="all">Semua status</option>
                            <option value="active">Aktif</option>
                            <option value="pending">Menunggu Verifikasi</option>
                            <option value="completed">Lunas</option>
                            <option value="rejected">Ditolak</option>
                        </select>
                        <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6" />
                        </svg>
                    </div>
                </div>
            </div>

            <x-table :head="['Kode Transaksi', 'Barang', 'Pinjaman', 'Jatuh Tempo', 'Status', '']">
                @foreach ($transactions as $transaction)
                    <tr
                        class="transition hover:bg-canvas/70"
                        x-show="statusFilter === 'all' || statusFilter === '{{ $transaction->status }}'"
                    >
                        <td class="whitespace-nowrap px-4 py-4">
                            <a href="{{ route('customer.transactions.show', $transaction->code) }}" class="font-mono text-xs font-semibold tabular-nums text-brand-navy transition hover:text-brand-orange">
                                {{ $transaction->code }}
                            </a>
                            <p class="mt-0.5 font-mono text-[11px] tabular-nums text-muted">{{ $formatDate($transaction->created_at) }}</p>
                        </td>
                        <td class="min-w-[168px] px-4 py-4">
                            <p class="whitespace-nowrap font-sans text-sm font-medium text-ink">{{ $transaction->item_name }}</p>
                            <p class="mt-0.5 whitespace-nowrap font-sans text-xs text-muted">{{ $transaction->category->name ?? '—' }}</p>
                        </td>
                        <td class="whitespace-nowrap px-4 py-4 text-right">
                            <p class="font-mono text-sm font-semibold tabular-nums text-ink">{{ $formatRp($transaction->loan_amount) }}</p>
                            <p class="mt-0.5 font-mono text-[11px] tabular-nums text-muted">Total {{ $formatRp($transaction->total_due) }}</p>
                        </td>
                        <td class="whitespace-nowrap px-4 py-4">
                            @if ($transaction->due_date)
                                <p class="font-mono text-xs font-medium tabular-nums text-ink">{{ $formatDate($transaction->due_date) }}</p>
                                <p class="mt-0.5 font-sans text-[11px] text-muted">{{ $transaction->tenor_months }} bulan tenor</p>
                            @else
                                <p class="font-mono text-xs tabular-nums text-muted">—</p>
                                <p class="mt-0.5 font-sans text-[11px] text-muted">
                                    {{ $transaction->status === 'pending' ? 'Belum ditetapkan' : 'Pengajuan ditolak' }}
                                </p>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-4 py-4">
                            <x-badge :status="$transaction->status" />
                        </td>
                        <td class="whitespace-nowrap px-4 py-4 text-right">
                            <a
                                href="{{ route('customer.transactions.show', $transaction->code) }}"
                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-line bg-surface text-brand-navy transition hover:border-brand-navy/30 hover:bg-canvas"
                                aria-label="Lihat detail {{ $transaction->code }}"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </x-table>

            <div class="flex flex-col gap-2 rounded-xl border border-line bg-surface px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="font-sans text-xs text-muted">
                    Menampilkan
                    <span class="font-mono font-semibold tabular-nums text-ink" x-text="statusFilter === 'all' ? {{ $transactions->count() }} : (statusCounts[statusFilter] ?? 0)"></span>
                    transaksi terbaru.
                </p>
                <p class="font-sans text-xs text-muted">Hanya Anda yang dapat melihat data ini.</p>
            </div>
        </section>
    </div>
@endsection
