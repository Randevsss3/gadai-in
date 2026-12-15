@extends('layouts.admin')

@section('title', 'Laporan Transaksi')
@section('breadcrumb', 'Panel Admin / Laporan')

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
        $statusLabels = [
            'active' => 'Aktif',
            'overdue' => 'Jatuh Tempo',
            'auction' => 'Siap Lelang',
            'completed' => 'Lunas',
            'rejected' => 'Ditolak',
            'pending' => 'Menunggu Taksiran',
        ];
        $reportData = $rows
            ->map(fn ($row) => [
                'date_iso' => \Illuminate\Support\Carbon::parse($row->date)->toDateString(),
                'date' => $formatDate($row->date),
                'code' => $row->code,
                'customer' => $row->customer,
                'item' => $row->item,
                'loan' => (int) $row->loan_amount,
                'interest' => (int) $row->interest_amount,
                'late_fee' => (int) $row->late_fee,
                'paid' => (int) $row->paid,
                'status' => $row->status,
                'status_label' => $statusLabels[$row->status] ?? ucfirst($row->status),
            ])
            ->values()
            ->all();
    @endphp

    <div
        class="space-y-6"
        x-data="{
            from: '{{ $period->from }}',
            to: '{{ $period->to }}',
            status: '',
            rows: @js($reportData),
            formatRp(value) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value || 0);
            },
            get filtered() {
                return this.rows.filter((row) => {
                    const withinRange = (! this.from || row.date_iso >= this.from)
                        && (! this.to || row.date_iso <= this.to);
                    const matchesStatus = this.status === '' || row.status === this.status;

                    return withinRange && matchesStatus;
                });
            },
            get totals() {
                return this.filtered.reduce((acc, row) => {
                    acc.loan += row.loan;
                    acc.interest += row.interest;
                    acc.late_fee += row.late_fee;
                    acc.paid += row.paid;

                    return acc;
                }, { loan: 0, interest: 0, late_fee: 0, paid: 0 });
            },
            statusClass(status) {
                if (status === 'active' || status === 'completed') {
                    return 'border-emerald-200 bg-emerald-50 text-emerald-700';
                }

                if (status === 'pending') {
                    return 'border-amber-200 bg-amber-50 text-amber-800';
                }

                return 'border-red-200 bg-red-50 text-red-700';
            },
            resetFilters() {
                this.from = '{{ $period->from }}';
                this.to = '{{ $period->to }}';
                this.status = '';
            },
        }"
    >
        <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
            <div>
                <p class="font-sans text-xs font-semibold uppercase tracking-[0.16em] text-brand-orange">Rekap & pembukuan</p>
                <h1 class="mt-2 font-display text-2xl font-bold tracking-tight text-ink sm:text-3xl">Laporan Transaksi</h1>
                <p class="mt-2 max-w-2xl font-sans text-sm leading-relaxed text-muted">
                    Pilih rentang tanggal dan status, lalu cetak laporan untuk rekap pendapatan periode tersebut.
                </p>
            </div>

            <x-button variant="navy" :href="route('dev.pdf.report')" target="_blank" rel="noopener">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 8V4h10v4M7 16H5a2 2 0 01-2-2v-4a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2h-2M7 14h10v6H7z" />
                </svg>
                Cetak Laporan
                <span class="rounded bg-red-100 px-1.5 py-0.5 font-mono text-[10px] font-bold tabular-nums text-red-700">PDF</span>
            </x-button>
        </div>

        <div class="rounded-2xl border border-line bg-surface p-4 shadow-card">
            <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-[repeat(2,minmax(0,1fr))_minmax(0,1fr)_auto] xl:items-end">
                <div>
                    <label for="report_from" class="mb-1.5 block text-sm font-medium text-ink">Dari tanggal</label>
                    <input
                        id="report_from"
                        type="date"
                        x-model="from"
                        class="block w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 font-mono text-sm tabular-nums text-ink shadow-sm transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                    >
                </div>

                <div>
                    <label for="report_to" class="mb-1.5 block text-sm font-medium text-ink">Sampai tanggal</label>
                    <input
                        id="report_to"
                        type="date"
                        x-model="to"
                        class="block w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 font-mono text-sm tabular-nums text-ink shadow-sm transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                    >
                </div>

                <div>
                    <label for="report_status" class="mb-1.5 block text-sm font-medium text-ink">Status</label>
                    <div class="relative">
                        <select
                            id="report_status"
                            x-model="status"
                            class="block w-full appearance-none rounded-xl border border-line bg-surface py-2.5 pl-3.5 pr-9 font-sans text-sm font-medium text-ink shadow-sm transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                        >
                            <option value="">Semua status</option>
                            <option value="active">Aktif</option>
                            <option value="overdue">Jatuh Tempo</option>
                            <option value="auction">Siap Lelang</option>
                            <option value="completed">Lunas</option>
                            <option value="rejected">Ditolak</option>
                        </select>
                        <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6" />
                        </svg>
                    </div>
                </div>

                <x-button variant="outline" x-on:click="resetFilters()">Reset</x-button>
            </div>
        </div>

        <div class="relative overflow-x-auto rounded-2xl border border-line bg-surface shadow-card">
            <table class="min-w-full divide-y divide-line text-left text-sm">
                <thead class="bg-canvas">
                    <tr>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 text-xs font-semibold uppercase tracking-wide text-muted">Tanggal</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 text-xs font-semibold uppercase tracking-wide text-muted">Kode</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 text-xs font-semibold uppercase tracking-wide text-muted">Nasabah</th>
                        <th scope="col" class="min-w-[180px] px-4 py-3 text-xs font-semibold uppercase tracking-wide text-muted">Barang</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-muted">Pinjaman</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-muted">Bunga</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-muted">Denda</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-muted">Dibayar</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 text-xs font-semibold uppercase tracking-wide text-muted">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-line">
                    <template x-for="row in filtered" :key="row.code">
                        <tr class="transition hover:bg-canvas/70">
                            <td class="whitespace-nowrap px-4 py-4">
                                <p class="font-mono text-xs tabular-nums text-ink" x-text="row.date"></p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4">
                                <p class="font-mono text-xs font-semibold tabular-nums text-brand-navy" x-text="row.code"></p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4">
                                <p class="font-sans text-sm font-medium text-ink" x-text="row.customer"></p>
                            </td>
                            <td class="min-w-[180px] px-4 py-4">
                                <p class="max-w-[200px] truncate font-sans text-sm text-ink" x-text="row.item" :title="row.item"></p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 text-right">
                                <p class="font-mono text-sm tabular-nums text-ink" x-text="formatRp(row.loan)"></p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 text-right">
                                <p class="font-mono text-sm tabular-nums text-ink" x-text="formatRp(row.interest)"></p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 text-right">
                                <p class="font-mono text-sm tabular-nums" x-bind:class="row.late_fee > 0 ? 'font-semibold text-red-600' : 'text-muted'" x-text="formatRp(row.late_fee)"></p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 text-right">
                                <p class="font-mono text-sm font-semibold tabular-nums text-ink" x-text="formatRp(row.paid)"></p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4">
                                <span class="inline-flex items-center rounded-full border px-2.5 py-1 font-sans text-xs font-semibold" x-bind:class="statusClass(row.status)" x-text="row.status_label"></span>
                            </td>
                        </tr>
                    </template>

                    <tr x-show="filtered.length === 0" x-cloak>
                        <td colspan="9" class="px-4 py-12 text-center">
                            <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-canvas text-muted">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-6m4 6V7m4 10v-3M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                            </span>
                            <p class="mt-3 font-sans text-sm font-medium text-ink">Tidak ada data laporan</p>
                            <p class="mt-1 font-sans text-xs text-muted">Ubah rentang tanggal atau filter status untuk melihat data lain.</p>
                        </td>
                    </tr>
                </tbody>

                <tfoot class="sticky bottom-0 z-10 bg-canvas">
                    <tr class="border-t-2 border-line">
                        <td colspan="4" class="whitespace-nowrap bg-canvas px-4 py-4">
                            <span class="font-sans text-xs font-semibold uppercase tracking-wide text-muted">Total kumulatif</span>
                            <span class="ml-2 font-mono text-xs tabular-nums text-muted" x-text="filtered.length + ' transaksi'"></span>
                        </td>
                        <td class="whitespace-nowrap bg-canvas px-4 py-4 text-right">
                            <p class="font-mono text-sm font-bold tabular-nums text-ink" x-text="formatRp(totals.loan)"></p>
                        </td>
                        <td class="whitespace-nowrap bg-canvas px-4 py-4 text-right">
                            <p class="font-mono text-sm font-bold tabular-nums text-ink" x-text="formatRp(totals.interest)"></p>
                        </td>
                        <td class="whitespace-nowrap bg-canvas px-4 py-4 text-right">
                            <p class="font-mono text-sm font-bold tabular-nums text-red-600" x-text="formatRp(totals.late_fee)"></p>
                        </td>
                        <td class="whitespace-nowrap bg-canvas px-4 py-4 text-right">
                            <p class="font-mono text-sm font-bold tabular-nums text-brand-navy" x-text="formatRp(totals.paid)"></p>
                        </td>
                        <td class="bg-canvas px-4 py-4"></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="flex items-start gap-3 rounded-2xl border border-brand-navy/10 bg-brand-navy/5 p-4">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-navy/10 text-brand-navy">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-6m4 6V7m4 10v-3M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
            </span>
            <p class="font-sans text-sm leading-relaxed text-muted">
                Total pada tabel akan sama dengan total pada PDF. Laporan PDF memuat header brand Gadai-In, periode, dan tanggal cetak.
            </p>
        </div>
    </div>
@endsection
