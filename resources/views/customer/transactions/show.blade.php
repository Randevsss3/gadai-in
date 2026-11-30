@extends('layouts.customer')

@section('title', 'Detail Transaksi')
@section('breadcrumb', 'Transaksi / Detail')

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
        $paidPercent = $transaction->total_due > 0
            ? min(100, (int) round($paidTotal / $transaction->total_due * 100))
            : 0;
        $daysRemaining = $transaction->due_date
            ? (int) now()->startOfDay()->diffInDays(\Illuminate\Support\Carbon::parse($transaction->due_date)->startOfDay(), false)
            : null;
    @endphp

    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <a href="{{ url('/dashboard#transaksi') }}" class="inline-flex items-center gap-1.5 font-sans text-xs font-semibold text-muted transition hover:text-brand-navy">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali ke Dashboard
                </a>
                <div class="mt-3 flex flex-wrap items-center gap-3">
                    <h1 class="font-display text-2xl font-bold tracking-tight text-ink sm:text-3xl">{{ $transaction->item_name }}</h1>
                    <x-badge :status="$transaction->status" />
                </div>
                <p class="mt-2 font-sans text-sm text-muted">
                    Kode transaksi <span class="font-mono text-xs font-semibold tabular-nums text-ink">{{ $transaction->code }}</span>
                    · diajukan <span class="font-mono text-xs font-semibold tabular-nums text-ink">{{ $formatDate($transaction->created_at) }}</span>
                </p>
            </div>

            <x-button variant="outline" size="sm" :href="url('/pengajuan/baru')">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                </svg>
                Ajukan Gadai Baru
            </x-button>
        </div>

        <div class="overflow-hidden rounded-2xl bg-brand-navy text-white shadow-sidebar">
            <div class="grid gap-6 p-6 lg:grid-cols-[1.15fr_1fr] lg:items-center lg:p-8">
                <div>
                    <p class="font-sans text-xs font-semibold uppercase tracking-[0.16em] text-white/55">Sisa tagihan</p>
                    <p class="mt-2 font-mono text-3xl font-bold leading-tight tabular-nums text-brand-yellow sm:text-4xl">{{ $formatRp($remaining) }}</p>
                    <p class="mt-2 font-sans text-sm text-white/65">
                        @if ($transaction->status === 'completed')
                            Pinjaman sudah lunas. Barang dapat diambil di kantor Gadai-In.
                        @elseif ($transaction->due_date)
                            Jatuh tempo <span class="font-mono text-xs font-semibold tabular-nums text-white">{{ $formatDate($transaction->due_date) }}</span>
                            @if ($daysRemaining !== null && $daysRemaining >= 0)
                                · <span class="font-semibold {{ $daysRemaining <= 7 ? 'text-amber-300' : 'text-white' }}">{{ $daysRemaining === 0 ? 'hari ini' : $daysRemaining.' hari lagi' }}</span>
                            @elseif ($daysRemaining !== null)
                                · <span class="font-semibold text-red-300">terlambat {{ abs($daysRemaining) }} hari</span>
                            @endif
                        @else
                            Menunggu verifikasi petugas. Jatuh tempo ditetapkan setelah pengajuan disetujui.
                        @endif
                    </p>

                    <div class="mt-5 max-w-md">
                        <div class="flex items-center justify-between gap-3 font-sans text-xs text-white/55">
                            <span>Terbayar {{ $formatRp($paidTotal) }}</span>
                            <span class="font-mono tabular-nums">{{ $paidPercent }}%</span>
                        </div>
                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-white/10">
                            <div class="h-full rounded-full bg-brand-yellow transition-all duration-500" style="width: {{ $paidPercent }}%"></div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 rounded-xl border border-white/10 bg-white/5 p-5">
                    <div>
                        <p class="font-sans text-[11px] font-semibold uppercase tracking-wide text-white/45">Pinjaman pokok</p>
                        <p class="mt-1.5 font-mono text-sm font-semibold tabular-nums text-white">{{ $formatRp($transaction->loan_amount) }}</p>
                    </div>
                    <div>
                        <p class="font-sans text-[11px] font-semibold uppercase tracking-wide text-white/45">Total tagihan</p>
                        <p class="mt-1.5 font-mono text-sm font-semibold tabular-nums text-white">{{ $formatRp($transaction->total_due) }}</p>
                    </div>
                    <div>
                        <p class="font-sans text-[11px] font-semibold uppercase tracking-wide text-white/45">Total dibayar</p>
                        <p class="mt-1.5 font-mono text-sm font-semibold tabular-nums text-emerald-300">{{ $formatRp($paidTotal) }}</p>
                    </div>
                    <div>
                        <p class="font-sans text-[11px] font-semibold uppercase tracking-wide text-white/45">Tenor</p>
                        <p class="mt-1.5 font-mono text-sm font-semibold tabular-nums text-white">{{ $transaction->tenor_months }} bulan</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_360px] xl:items-start">
            <div class="min-w-0 space-y-6">
                <x-card padding="lg">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h2 class="font-display text-lg font-semibold text-ink">Rincian biaya &amp; bunga</h2>
                            <p class="mt-1 font-sans text-sm text-muted">Komponen yang membentuk total tagihan Anda.</p>
                        </div>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-navy/5 text-brand-navy">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6M9 12h6M9 17h4M5 3h14a1 1 0 011 1v16l-3-2-2 2-3-2-3 2-2-2-3 2V4a1 1 0 011-1z" />
                            </svg>
                        </span>
                    </div>

                    <dl class="mt-5 divide-y divide-line">
                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="font-sans text-sm text-muted">Nilai taksiran barang</dt>
                            <dd class="font-mono text-sm font-semibold tabular-nums text-ink">{{ $formatRp($transaction->appraisal_value) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="font-sans text-sm text-muted">Pinjaman disetujui</dt>
                            <dd class="font-mono text-sm font-semibold tabular-nums text-ink">{{ $formatRp($transaction->loan_amount) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="font-sans text-sm text-muted">
                                Bunga
                                <span class="ml-1 font-mono text-xs tabular-nums text-muted">{{ number_format((float) $transaction->interest_rate, 1, ',', '.') }}% / bulan × {{ $transaction->tenor_months }}</span>
                            </dt>
                            <dd class="font-mono text-sm font-semibold tabular-nums text-ink">{{ $formatRp($transaction->interest_amount) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="font-sans text-sm text-muted">Biaya administrasi</dt>
                            <dd class="font-mono text-sm font-semibold tabular-nums text-ink">{{ $formatRp($transaction->admin_fee) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="font-sans text-sm font-semibold text-ink">Total tagihan</dt>
                            <dd class="font-mono text-sm font-bold tabular-nums text-ink">{{ $formatRp($transaction->total_due) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="font-sans text-sm text-muted">Total pembayaran</dt>
                            <dd class="font-mono text-sm font-semibold tabular-nums text-emerald-700">− {{ $formatRp($paidTotal) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 pt-4">
                            <dt class="font-sans text-sm font-semibold text-brand-navy">Sisa tagihan</dt>
                            <dd class="font-mono text-base font-bold tabular-nums text-brand-navy">{{ $formatRp($remaining) }}</dd>
                        </div>
                    </dl>
                </x-card>

                <x-card padding="lg">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h2 class="font-display text-lg font-semibold text-ink">Galeri foto barang</h2>
                            <p class="mt-1 font-sans text-sm text-muted">Foto yang Anda unggah saat pengajuan.</p>
                        </div>
                        <x-badge color="neutral" :label="$transaction->photos->count().' foto'" class="shrink-0 whitespace-nowrap" />
                    </div>

                    @if ($transaction->photos->isNotEmpty())
                        <div class="mt-5 grid gap-3 sm:grid-cols-3">
                            @foreach ($transaction->photos as $photo)
                                <div class="group relative overflow-hidden rounded-xl border border-line bg-canvas {{ $loop->first ? 'sm:col-span-2 sm:row-span-2' : '' }}">
                                    <img
                                        src="{{ asset($photo->path) }}"
                                        alt="Foto {{ $transaction->item_name }} {{ $loop->iteration }}"
                                        class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03] {{ $loop->first ? 'aspect-square sm:aspect-[4/3]' : 'aspect-square' }}"
                                        @if (! $loop->first) style="object-position: {{ $loop->iteration === 2 ? '45% 30%' : '70% 65%' }}; transform: scale(1.35);" @endif
                                    >
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="mt-5 flex flex-col items-center justify-center rounded-xl border border-dashed border-line bg-canvas px-6 py-10 text-center">
                            <svg class="h-8 w-8 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.5-4.5a1 1 0 011.4 0L14 15.5m0 0l1.6-1.6a1 1 0 011.4 0L20 16.5M4 5h16v14H4z" />
                            </svg>
                            <p class="mt-2 font-sans text-sm text-muted">Belum ada foto barang untuk transaksi ini.</p>
                        </div>
                    @endif
                </x-card>

                <div>
                    <div class="mb-4 flex items-end justify-between gap-3">
                        <div>
                            <h2 class="font-display text-lg font-semibold text-ink">Riwayat pembayaran angsuran</h2>
                            <p class="mt-1 font-sans text-sm text-muted">Pembayaran dicatat petugas dan langsung memperbarui sisa tagihan.</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto rounded-2xl border border-line bg-surface shadow-card">
                        <table class="min-w-full divide-y divide-line text-left text-sm">
                            <thead class="bg-canvas">
                                <tr>
                                    <th scope="col" class="whitespace-nowrap px-3 py-3 text-[10px] font-semibold uppercase tracking-wide text-muted sm:px-4 sm:text-xs">Kode Pembayaran</th>
                                    <th scope="col" class="whitespace-nowrap px-3 py-3 text-[10px] font-semibold uppercase tracking-wide text-muted sm:px-4 sm:text-xs">Tanggal</th>
                                    <th scope="col" class="hidden whitespace-nowrap px-3 py-3 text-[10px] font-semibold uppercase tracking-wide text-muted sm:px-4 sm:text-xs sm:table-cell">Metode</th>
                                    <th scope="col" class="whitespace-nowrap px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-muted">Nominal</th>
                                    <th scope="col" class="hidden whitespace-nowrap px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-muted sm:table-cell">Denda</th>
                                    <th scope="col" class="hidden whitespace-nowrap px-3 py-3 text-[10px] font-semibold uppercase tracking-wide text-muted sm:px-4 sm:text-xs md:table-cell">Catatan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-line">
                                @forelse ($transaction->payments as $payment)
                                    <tr class="transition hover:bg-canvas/70">
                                        <td class="whitespace-nowrap px-3 py-4 sm:px-4">
                                            <p class="font-mono text-[11px] font-semibold tabular-nums text-brand-navy sm:text-xs">{{ $payment->code }}</p>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 sm:px-4">
                                            <p class="font-mono text-[11px] font-medium tabular-nums text-ink sm:text-xs">{{ $formatDate($payment->paid_at) }}</p>
                                        </td>
                                        <td class="hidden whitespace-nowrap px-3 py-4 sm:px-4 sm:table-cell">
                                            <span class="inline-flex items-center gap-1.5 font-sans text-sm text-ink">
                                                @if ($payment->method === 'cash')
                                                    <svg class="h-4 w-4 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                                        <rect x="2" y="6" width="20" height="12" rx="2" />
                                                        <circle cx="12" cy="12" r="2.5" />
                                                    </svg>
                                                    Tunai
                                                @else
                                                    <svg class="h-4 w-4 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 14h18M5 6h14a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z" />
                                                    </svg>
                                                    Transfer
                                                @endif
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 sm:px-4 text-right">
                                            <p class="font-mono text-sm font-semibold tabular-nums text-ink">{{ $formatRp($payment->amount) }}</p>
                                        </td>
                                        <td class="hidden whitespace-nowrap px-3 py-4 sm:px-4 text-right sm:table-cell">
                                            <p class="font-mono text-sm tabular-nums {{ $payment->late_fee > 0 ? 'font-semibold text-red-600' : 'text-muted' }}">{{ $formatRp($payment->late_fee) }}</p>
                                        </td>
                                        <td class="hidden px-3 py-4 md:table-cell md:px-4">
                                            <p class="font-sans text-sm text-muted">{{ $payment->note ?: '—' }}</p>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-10 text-center">
                                            <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-canvas text-muted">
                                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </span>
                                            <p class="mt-3 font-sans text-sm font-medium text-ink">Belum ada pembayaran</p>
                                            <p class="mt-1 font-sans text-xs text-muted">Riwayat akan tampil setelah petugas mencatat pembayaran pertama.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <aside class="min-w-0 space-y-6 xl:sticky xl:top-24">
                <x-card padding="lg">
                    <h2 class="font-display text-lg font-semibold text-ink">Informasi barang</h2>

                    <dl class="mt-4 space-y-3">
                        <div class="flex items-start justify-between gap-4">
                            <dt class="font-sans text-sm text-muted">Kategori</dt>
                            <dd class="text-right font-sans text-sm font-medium text-ink">{{ $transaction->category->name ?? '—' }}</dd>
                        </div>
                        @if ($transaction->weight_gram)
                            <div class="flex items-start justify-between gap-4">
                                <dt class="font-sans text-sm text-muted">Berat &amp; kadar</dt>
                                <dd class="text-right font-mono text-sm font-medium tabular-nums text-ink">
                                    {{ rtrim(rtrim(number_format((float) $transaction->weight_gram, 2, ',', '.'), '0'), ',') }} gram · {{ $transaction->karat }}K
                                </dd>
                            </div>
                        @else
                            <div class="flex items-start justify-between gap-4">
                                <dt class="font-sans text-sm text-muted">Harga pasar</dt>
                                <dd class="text-right font-mono text-sm font-medium tabular-nums text-ink">{{ $formatRp($transaction->market_value) }}</dd>
                            </div>
                        @endif
                        <div class="flex items-start justify-between gap-4">
                            <dt class="font-sans text-sm text-muted">Tanggal cair</dt>
                            <dd class="text-right font-mono text-sm font-medium tabular-nums text-ink">{{ $formatDate($transaction->disbursed_at) }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="font-sans text-sm text-muted">Jatuh tempo</dt>
                            <dd class="text-right font-mono text-sm font-medium tabular-nums text-ink">{{ $formatDate($transaction->due_date) }}</dd>
                        </div>
                    </dl>

                    <div class="mt-5 rounded-xl border border-line bg-canvas p-4">
                        <p class="font-sans text-xs font-semibold uppercase tracking-wide text-muted">Deskripsi kondisi</p>
                        <p class="mt-2 font-sans text-sm leading-relaxed text-ink">{{ $transaction->item_description }}</p>
                    </div>

                    @if ($transaction->officer_note)
                        <div class="mt-3 rounded-xl border border-brand-navy/10 bg-brand-navy/5 p-4">
                            <p class="font-sans text-xs font-semibold uppercase tracking-wide text-brand-navy">Catatan petugas</p>
                            <p class="mt-2 font-sans text-sm leading-relaxed text-muted">{{ $transaction->officer_note }}</p>
                        </div>
                    @endif

                    @if ($transaction->rejection_reason)
                        <div class="mt-3 rounded-xl border border-red-200 bg-red-50 p-4">
                            <p class="font-sans text-xs font-semibold uppercase tracking-wide text-red-700">Alasan penolakan</p>
                            <p class="mt-2 font-sans text-sm leading-relaxed text-red-700">{{ $transaction->rejection_reason }}</p>
                        </div>
                    @endif
                </x-card>

                <x-card>
                    <div class="flex items-start gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-yellow/20 text-brand-navy">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v5c0 4.5-3 8.5-7 10-4-1.5-7-5.5-7-10V6l7-3z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 12l1.8 1.8 3.7-3.8" />
                            </svg>
                        </span>
                        <div>
                            <h2 class="font-display text-sm font-semibold text-brand-navy">Barang Anda aman</h2>
                            <p class="mt-1.5 font-sans text-xs leading-relaxed text-muted">
                                Barang tersimpan di kantor Gadai-In dan diasuransikan selama pinjaman berjalan. Simpan kode transaksi untuk pengambilan.
                            </p>
                        </div>
                    </div>
                </x-card>
            </aside>
        </div>
    </div>
@endsection
