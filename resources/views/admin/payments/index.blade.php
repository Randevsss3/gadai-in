@extends('layouts.admin')

@section('title', 'Pembayaran Angsuran')
@section('breadcrumb', 'Panel Admin / Pembayaran')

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
        <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
            <div>
                <p class="font-sans text-xs font-semibold uppercase tracking-[0.16em] text-brand-orange">Operasional gadai</p>
                <h1 class="mt-2 font-display text-2xl font-bold tracking-tight text-ink sm:text-3xl">Pembayaran Angsuran</h1>
                <p class="mt-2 max-w-2xl font-sans text-sm leading-relaxed text-muted">
                    Catat pembayaran angsuran atau pelunasan nasabah dan cetak bukti pembayaran.
                </p>
            </div>

            <x-button
                variant="navy"
                x-data
                x-on:click="$dispatch('open-modal', 'pembayaran-baru')"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                </svg>
                Tambah Data
            </x-button>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <x-card padding="none" class="border-t-4 border-t-emerald-400">
                <div class="p-5">
                    <p class="font-sans text-xs font-semibold uppercase tracking-wide text-muted">Total Pembayaran Diterima</p>
                    <p class="mt-2 font-mono text-xl font-bold tabular-nums text-ink">{{ $formatRp($totalCollected) }}</p>
                    <p class="mt-1 font-sans text-xs text-muted">Dari {{ $payments->count() }} transaksi pembayaran</p>
                </div>
            </x-card>
            <x-card padding="none" class="border-t-4 border-t-red-400">
                <div class="p-5">
                    <p class="font-sans text-xs font-semibold uppercase tracking-wide text-muted">Denda Terkumpul</p>
                    <p class="mt-2 font-mono text-xl font-bold tabular-nums text-ink">{{ $formatRp($totalLateFee) }}</p>
                    <p class="mt-1 font-sans text-xs text-muted">Denda keterlambatan yang tercakup</p>
                </div>
            </x-card>
            <x-card padding="none" class="border-t-4 border-t-brand-yellow">
                <div class="p-5">
                    <p class="font-sans text-xs font-semibold uppercase tracking-wide text-muted">Transaksi Dapat Dibayar</p>
                    <p class="mt-2 font-mono text-xl font-bold tabular-nums text-ink">{{ count($paymentTransactions) }}</p>
                    <p class="mt-1 font-sans text-xs text-muted">Berstatus aktif atau jatuh tempo</p>
                </div>
            </x-card>
        </div>

        <section class="space-y-3">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="font-display text-lg font-semibold text-ink">Riwayat Pembayaran</h2>
                    <p class="mt-1 font-sans text-sm text-muted">Semua pembayaran yang dicatat petugas.</p>
                </div>
                <p class="font-sans text-xs text-muted">Kode pembayaran berformat <span class="font-mono tabular-nums text-ink">PAY-YYYYMMDD-XXXX</span></p>
            </div>

            <x-table :head="['Kode Pembayaran', 'Transaksi', 'Nasabah', 'Tanggal Bayar', 'Metode', 'Nominal', 'Denda', 'Bukti']">
                @forelse ($payments as $payment)
                    <tr class="transition hover:bg-canvas/70">
                        <td class="whitespace-nowrap px-4 py-4">
                            <p class="font-mono text-xs font-semibold tabular-nums text-brand-navy">{{ $payment->code }}</p>
                            @if ($payment->note)
                                <p class="mt-0.5 max-w-[190px] truncate font-sans text-[11px] text-muted" title="{{ $payment->note }}">{{ $payment->note }}</p>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-4 py-4">
                            <a href="{{ route('admin.transactions.show', $payment->transaction->code) }}" class="font-mono text-xs font-semibold tabular-nums text-brand-navy transition hover:text-brand-orange">
                                {{ $payment->transaction->code }}
                            </a>
                            <p class="mt-0.5 max-w-[180px] truncate font-sans text-xs text-muted">{{ $payment->transaction->item_name }}</p>
                        </td>
                        <td class="whitespace-nowrap px-4 py-4">
                            <p class="font-sans text-sm font-medium text-ink">{{ $payment->customer->name }}</p>
                            <p class="mt-0.5 font-mono text-[11px] tabular-nums text-muted">{{ $payment->customer->phone }}</p>
                        </td>
                        <td class="whitespace-nowrap px-4 py-4">
                            <p class="font-mono text-xs font-medium tabular-nums text-ink">{{ $formatDate($payment->paid_at) }}</p>
                        </td>
                        <td class="whitespace-nowrap px-4 py-4">
                            @if ($payment->method === 'cash')
                                <x-badge color="emerald">Tunai</x-badge>
                            @else
                                <x-badge color="navy">Transfer</x-badge>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-4 py-4 text-right">
                            <p class="font-mono text-sm font-semibold tabular-nums text-ink">{{ $formatRp($payment->amount) }}</p>
                        </td>
                        <td class="whitespace-nowrap px-4 py-4 text-right">
                            <p class="font-mono text-sm tabular-nums {{ $payment->late_fee > 0 ? 'font-semibold text-red-600' : 'text-muted' }}">{{ $formatRp($payment->late_fee) }}</p>
                        </td>
                        <td class="whitespace-nowrap px-4 py-4 text-right">
                            <a
                                href="{{ route('dev.pdf.receipt') }}"
                                target="_blank"
                                rel="noopener"
                                class="inline-flex items-center gap-1.5 rounded-full border border-red-200 bg-red-50 px-2.5 py-1 font-sans text-xs font-semibold text-red-700 transition hover:border-red-300 hover:bg-red-100"
                                title="Cetak bukti pembayaran PDF"
                                aria-label="Cetak bukti {{ $payment->code }}"
                            >
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 8V4h10v4M7 16H5a2 2 0 01-2-2v-4a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2h-2M7 14h10v6H7z" />
                                </svg>
                                PDF
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-12 text-center">
                            <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-canvas text-muted">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 7h20v10H2zM6 12h.01M18 12h.01M12 10a2 2 0 100 4 2 2 0 000-4z" />
                                </svg>
                            </span>
                            <p class="mt-3 font-sans text-sm font-medium text-ink">Belum ada pembayaran</p>
                            <p class="mt-1 font-sans text-xs text-muted">Pembayaran yang dicatat petugas akan muncul di sini.</p>
                        </td>
                    </tr>
                @endforelse
            </x-table>
        </section>

        <div class="flex items-start gap-3 rounded-2xl border border-brand-navy/10 bg-brand-navy/5 p-4">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-navy/10 text-brand-navy">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </span>
            <p class="font-sans text-sm leading-relaxed text-muted">
                Sisa tagihan dihitung dari total tagihan ditambah denda berjalan dikurangi total pembayaran. Pembayaran yang membuat sisa tagihan menjadi nol akan menandai transaksi sebagai <span class="font-semibold text-ink">Lunas</span>.
            </p>
        </div>
    </div>

    <x-modal name="pembayaran-baru" maxWidth="2xl">
        <div
            x-data="{
                query: '',
                selected: null,
                open: false,
                amount: '',
                method: 'cash',
                transactions: @js($paymentTransactions),
                get matches() {
                    const keyword = this.query.trim().toLowerCase();

                    if (keyword === '') {
                        return this.transactions.slice(0, 5);
                    }

                    return this.transactions
                        .filter((transaction) => (transaction.code + ' ' + transaction.customer + ' ' + transaction.item).toLowerCase().includes(keyword))
                        .slice(0, 5);
                },
                choose(transaction) {
                    this.selected = transaction;
                    this.query = transaction.code + ' — ' + transaction.customer;
                    this.amount = transaction.remaining;
                    this.open = false;
                },
                clearSelection() {
                    this.selected = null;
                    this.query = '';
                    this.amount = '';
                    this.open = false;
                },
                formatRp(value) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                },
                get numericAmount() {
                    return Number(this.amount) || 0;
                },
                get remainingAfter() {
                    return this.selected ? Math.max(this.selected.remaining - this.numericAmount, 0) : 0;
                },
                get isOverpay() {
                    return this.selected !== null && this.numericAmount > this.selected.remaining;
                }
            }"
            x-on:click.outside="open = false"
        >
            <div class="flex items-start justify-between gap-4 border-b border-line px-6 py-5">
                <div>
                    <h2 class="font-display text-lg font-semibold text-ink">Tambah Pembayaran</h2>
                    <p class="mt-1 font-sans text-sm text-muted">Cari transaksi aktif, lalu masukkan nominal pembayaran.</p>
                </div>
                <button type="button" x-on:click="$dispatch('close-modal', 'pembayaran-baru')" class="rounded-lg p-1.5 text-muted transition hover:bg-canvas hover:text-ink" aria-label="Tutup modal">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form x-on:submit.prevent="$dispatch('close-modal', 'pembayaran-baru')" class="px-6 py-5">
                <div class="relative">
                    <label for="payment_transaction" class="mb-1.5 block text-sm font-medium text-ink">Cari transaksi <span class="text-brand-orange">*</span></label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-muted">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="11" cy="11" r="7" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 20l-3.5-3.5" />
                            </svg>
                        </span>
                        <input
                            id="payment_transaction"
                            type="text"
                            x-model="query"
                            x-on:focus="open = true"
                            x-on:input="open = true; selected = null"
                            placeholder="Ketik kode transaksi atau nama nasabah..."
                            autocomplete="off"
                            class="block w-full rounded-xl border border-line bg-surface py-2.5 pl-10 pr-10 font-sans text-sm text-ink shadow-sm placeholder:text-muted/60 transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                        >
                        <button
                            type="button"
                            x-show="selected"
                            x-cloak
                            x-on:click="clearSelection()"
                            class="absolute inset-y-0 right-0 flex w-10 items-center justify-center text-muted transition hover:text-ink"
                            aria-label="Hapus pilihan transaksi"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div
                        x-show="open"
                        x-cloak
                        class="absolute z-20 mt-1 max-h-64 w-full overflow-y-auto rounded-xl border border-line bg-surface shadow-card"
                    >
                        <template x-for="transaction in matches" :key="transaction.code">
                            <button
                                type="button"
                                x-on:click="choose(transaction)"
                                class="flex w-full flex-col gap-1 border-b border-line px-4 py-3 text-left transition last:border-b-0 hover:bg-canvas"
                            >
                                <span class="flex items-center justify-between gap-3">
                                    <span class="font-mono text-xs font-semibold tabular-nums text-brand-navy" x-text="transaction.code"></span>
                                    <span class="font-mono text-xs font-semibold tabular-nums text-ink" x-text="formatRp(transaction.remaining)"></span>
                                </span>
                                <span class="flex items-center justify-between gap-3">
                                    <span class="font-sans text-sm text-ink" x-text="transaction.customer"></span>
                                    <span class="font-sans text-[11px] text-muted" x-text="transaction.item"></span>
                                </span>
                            </button>
                        </template>
                        <p x-show="matches.length === 0" class="px-4 py-4 font-sans text-sm text-muted">
                            Transaksi aktif tidak ditemukan.
                        </p>
                    </div>
                </div>

                <template x-if="selected">
                    <div class="mt-4 rounded-xl border border-line bg-canvas p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-mono text-xs font-semibold tabular-nums text-brand-navy" x-text="selected.code"></p>
                                <p class="mt-1 font-sans text-sm font-semibold text-ink" x-text="selected.customer"></p>
                                <p class="mt-0.5 font-sans text-xs text-muted" x-text="selected.item"></p>
                            </div>
                            <span
                                class="inline-flex items-center rounded-full border border-amber-200 bg-amber-50 px-2.5 py-1 font-sans text-[11px] font-semibold text-amber-800"
                                x-text="selected.status === 'overdue' ? 'Jatuh Tempo' : 'Aktif'"
                            ></span>
                        </div>

                        <dl class="mt-4 grid gap-3 sm:grid-cols-2">
                            <div>
                                <dt class="font-sans text-[11px] font-semibold uppercase tracking-wide text-muted">Sisa tagihan</dt>
                                <dd class="mt-1 font-mono text-sm font-bold tabular-nums text-ink" x-text="formatRp(selected.remaining)"></dd>
                            </div>
                            <div>
                                <dt class="font-sans text-[11px] font-semibold uppercase tracking-wide text-muted">Denda berjalan</dt>
                                <dd class="mt-1 font-mono text-sm font-semibold tabular-nums text-red-600" x-text="formatRp(selected.late_fee)"></dd>
                            </div>
                        </dl>
                    </div>
                </template>

                <div x-show="!selected" class="mt-4 rounded-xl border border-dashed border-line bg-canvas px-4 py-3">
                    <p class="font-sans text-xs leading-relaxed text-muted">
                        Pilih salah satu transaksi aktif di atas untuk melihat sisa tagihan dan denda berjalan.
                    </p>
                </div>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="paid_at" class="mb-1.5 block text-sm font-medium text-ink">Tanggal bayar <span class="text-brand-orange">*</span></label>
                        <input
                            id="paid_at"
                            name="paid_at"
                            type="date"
                            value="{{ now()->format('Y-m-d') }}"
                            max="{{ now()->format('Y-m-d') }}"
                            required
                            class="block w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 font-mono text-sm tabular-nums text-ink shadow-sm transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                        >
                    </div>

                    <div>
                        <label for="payment_amount" class="mb-1.5 block text-sm font-medium text-ink">Nominal pembayaran (Rp) <span class="text-brand-orange">*</span></label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center font-mono text-sm text-muted">Rp</span>
                            <input
                                id="payment_amount"
                                name="amount"
                                type="number"
                                min="1"
                                step="1000"
                                x-model="amount"
                                x-bind:max="selected ? selected.remaining : null"
                                x-bind:disabled="! selected"
                                required
                                placeholder="0"
                                class="block w-full rounded-xl border border-line bg-surface py-2.5 pl-10 pr-3.5 font-mono text-sm tabular-nums text-ink shadow-sm placeholder:text-muted/60 transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20 disabled:cursor-not-allowed disabled:bg-canvas disabled:text-muted"
                            >
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <span class="mb-1.5 block text-sm font-medium text-ink">Metode pembayaran <span class="text-brand-orange">*</span></span>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="flex cursor-pointer items-center gap-3 rounded-xl border px-4 py-3 transition" x-bind:class="method === 'cash' ? 'border-brand-navy bg-brand-navy/5' : 'border-line bg-surface hover:border-brand-navy/30'">
                            <input type="radio" name="method" value="cash" x-model="method" class="h-4 w-4 border-line text-brand-navy focus:ring-brand-navy/30">
                            <span class="flex items-center gap-2 font-sans text-sm font-medium text-ink">
                                <svg class="h-4 w-4 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <rect x="2" y="6" width="20" height="12" rx="2" />
                                    <circle cx="12" cy="12" r="2.5" />
                                </svg>
                                Tunai
                            </span>
                        </label>
                        <label class="flex cursor-pointer items-center gap-3 rounded-xl border px-4 py-3 transition" x-bind:class="method === 'transfer' ? 'border-brand-navy bg-brand-navy/5' : 'border-line bg-surface hover:border-brand-navy/30'">
                            <input type="radio" name="method" value="transfer" x-model="method" class="h-4 w-4 border-line text-brand-navy focus:ring-brand-navy/30">
                            <span class="flex items-center gap-2 font-sans text-sm font-medium text-ink">
                                <svg class="h-4 w-4 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 14h18M5 6h14a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z" />
                                </svg>
                                Transfer
                            </span>
                        </label>
                    </div>
                </div>

                <div class="mt-4">
                    <label for="payment_note" class="mb-1.5 block text-sm font-medium text-ink">Catatan</label>
                    <textarea
                        id="payment_note"
                        name="note"
                        rows="2"
                        placeholder="Catatan pembayaran, opsional."
                        class="block w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 font-sans text-sm text-ink shadow-sm placeholder:text-muted/60 transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                    ></textarea>
                </div>

                <div x-show="isOverpay" x-cloak class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3">
                    <p class="font-sans text-sm font-medium text-red-700">Nominal pembayaran melebihi sisa tagihan.</p>
                </div>

                <div x-show="selected" x-cloak class="mt-4 flex items-center justify-between gap-3 rounded-xl border border-line bg-canvas px-4 py-3">
                    <span class="font-sans text-xs font-semibold uppercase tracking-wide text-muted">Sisa setelah pembayaran</span>
                    <span class="font-mono text-sm font-bold tabular-nums" x-bind:class="remainingAfter === 0 ? 'text-emerald-700' : 'text-ink'" x-text="formatRp(remainingAfter)"></span>
                </div>

                <div class="mt-6 flex flex-col-reverse gap-2 border-t border-line pt-5 sm:flex-row sm:justify-end">
                    <x-button variant="outline" type="button" x-on:click="$dispatch('close-modal', 'pembayaran-baru')">Batal</x-button>
                    <x-button variant="navy" type="submit" x-bind:disabled="! selected || isOverpay">
                        Simpan Pembayaran
                    </x-button>
                </div>
            </form>
        </div>
    </x-modal>
@endsection
