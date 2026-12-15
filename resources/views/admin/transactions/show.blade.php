@extends('layouts.admin')

@section('title', 'Detail & Verifikasi Transaksi')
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
        $formatDateTime = function ($value) use ($months) {
            if (! $value) {
                return '—';
            }

            $date = \Illuminate\Support\Carbon::parse($value);

            return $date->format('d').' '.$months[(int) $date->format('n')].' '.$date->format('Y').' • '.$date->format('H:i');
        };
        $formatRp = fn ($value) => 'Rp '.number_format((int) $value, 0, ',', '.');
        $isPending = $transaction->status === 'pending';
        $showPaymentSummary = in_array($transaction->status, ['active', 'overdue', 'completed'], true);
        $paidPercent = $transaction->total_due > 0
            ? min(100, (int) round($paidTotal / $transaction->total_due * 100))
            : 0;
        $appraisal = $transaction->appraisal_value;
    @endphp

    <div class="space-y-6" x-data>
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <a href="{{ route('admin.transactions.index') }}" class="inline-flex items-center gap-1.5 font-sans text-xs font-semibold text-muted transition hover:text-brand-navy">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali ke Manajemen Transaksi
                </a>
                <div class="mt-3 flex flex-wrap items-center gap-3">
                    <h1 class="font-display text-2xl font-bold tracking-tight text-ink sm:text-3xl">{{ $transaction->item_name }}</h1>
                    <x-badge :status="$transaction->status" />
                </div>
                <p class="mt-2 font-sans text-sm text-muted">
                    Kode transaksi <span class="font-mono text-xs font-semibold tabular-nums text-ink">{{ $transaction->code }}</span>
                    • diajukan <span class="font-mono text-xs font-semibold tabular-nums text-ink">{{ $formatDate($transaction->created_at) }}</span>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if (in_array($transaction->status, ['active', 'overdue', 'completed', 'auction'], true))
                    <x-button variant="outline" size="sm" :href="route('dev.pdf.pawn-letter')" target="_blank" rel="noopener">
                        Cetak Surat Gadai
                        <span class="rounded bg-red-100 px-1.5 py-0.5 font-mono text-[10px] font-bold tabular-nums text-red-700">PDF</span>
                    </x-button>
                @endif
                @if (in_array($transaction->status, ['active', 'overdue'], true))
                    <x-button variant="navy" size="sm" :href="route('admin.payments.index')">Catat Pembayaran</x-button>
                @endif
                <x-button variant="outline" size="sm" :href="route('admin.transactions.index')">Daftar Transaksi</x-button>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <x-card padding="none">
                <div class="p-5">
                    <p class="font-sans text-xs font-semibold uppercase tracking-wide text-muted">Pinjaman diajukan</p>
                    <p class="mt-2 font-mono text-xl font-bold tabular-nums text-ink">{{ $formatRp($transaction->loan_amount) }}</p>
                    <p class="mt-1 font-sans text-xs text-muted">Tenor {{ $transaction->tenor_months }} bulan</p>
                </div>
            </x-card>
            <x-card padding="none">
                <div class="p-5">
                    <p class="font-sans text-xs font-semibold uppercase tracking-wide text-muted">{{ $isPending ? 'Taksiran awal' : 'Taksiran final' }}</p>
                    <p class="mt-2 font-mono text-xl font-bold tabular-nums text-ink">{{ $formatRp($appraisal) }}</p>
                    <p class="mt-1 font-sans text-xs text-muted">{{ $isPending ? 'Estimasi saat pengajuan' : 'Dikunci saat verifikasi' }}</p>
                </div>
            </x-card>
            <x-card padding="none" class="border-t-4 border-t-brand-yellow">
                <div class="p-5">
                    <p class="font-sans text-xs font-semibold uppercase tracking-wide text-muted">Batas LTV {{ $transaction->category->name }}</p>
                    <p class="mt-2 font-mono text-xl font-bold tabular-nums text-brand-navy">{{ $formatRp($ltvLimit) }}</p>
                    <p class="mt-1 font-sans text-xs text-muted">Maksimal pinjaman berdasarkan taksiran</p>
                </div>
            </x-card>
        </div>

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_380px] xl:items-start">
            <div class="min-w-0 space-y-6">
                <x-card padding="lg">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h2 class="font-display text-lg font-semibold text-ink">Informasi Nasabah</h2>
                            <p class="mt-1 font-sans text-sm text-muted">Data pemohon yang tercatat pada sistem.</p>
                        </div>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-navy/5 text-brand-navy">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </span>
                    </div>

                    <dl class="mt-5 grid gap-x-8 gap-y-4 sm:grid-cols-2">
                        <div>
                            <dt class="font-sans text-xs font-semibold uppercase tracking-wide text-muted">Nama lengkap</dt>
                            <dd class="mt-1 font-sans text-sm font-semibold text-ink">{{ $transaction->user->name }}</dd>
                        </div>
                        <div>
                            <dt class="font-sans text-xs font-semibold uppercase tracking-wide text-muted">NIK</dt>
                            <dd class="mt-1 font-mono text-sm tabular-nums text-ink">{{ $transaction->user->nik }}</dd>
                        </div>
                        <div>
                            <dt class="font-sans text-xs font-semibold uppercase tracking-wide text-muted">No. HP</dt>
                            <dd class="mt-1 font-mono text-sm tabular-nums text-ink">{{ $transaction->user->phone }}</dd>
                        </div>
                        <div>
                            <dt class="font-sans text-xs font-semibold uppercase tracking-wide text-muted">Email</dt>
                            <dd class="mt-1 font-sans text-sm text-ink">{{ $transaction->user->email }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="font-sans text-xs font-semibold uppercase tracking-wide text-muted">Alamat</dt>
                            <dd class="mt-1 font-sans text-sm leading-relaxed text-ink">{{ $transaction->user->address }}</dd>
                        </div>
                        <div>
                            <dt class="font-sans text-xs font-semibold uppercase tracking-wide text-muted">Nasabah sejak</dt>
                            <dd class="mt-1 font-mono text-sm tabular-nums text-ink">{{ $formatDate($transaction->user->created_at) }}</dd>
                        </div>
                        <div>
                            <dt class="font-sans text-xs font-semibold uppercase tracking-wide text-muted">Status akun</dt>
                            <dd class="mt-1">
                                <x-badge :color="$transaction->user->is_active ? 'emerald' : 'red'" :label="$transaction->user->is_active ? 'Aktif' : 'Nonaktif'" />
                            </dd>
                        </div>
                    </dl>
                </x-card>

                <x-card padding="lg">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="font-display text-lg font-semibold text-ink">Data Barang</h2>
                            <p class="mt-1 font-sans text-sm text-muted">Rincian barang jaminan yang diajukan nasabah.</p>
                        </div>
                        <x-badge color="neutral">{{ $transaction->category->name }}</x-badge>
                    </div>

                    <div class="mt-5 rounded-xl border border-line bg-canvas p-4">
                        <p class="font-sans text-xs font-semibold uppercase tracking-wide text-muted">Deskripsi kondisi</p>
                        <p class="mt-2 font-sans text-sm leading-relaxed text-ink">{{ $transaction->item_description }}</p>
                    </div>

                    <dl class="mt-5 divide-y divide-line">
                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="font-sans text-sm text-muted">Kategori</dt>
                            <dd class="font-sans text-sm font-medium text-ink">{{ $transaction->category->name }}</dd>
                        </div>
                        @if ($transaction->weight_gram)
                            <div class="flex items-center justify-between gap-4 py-3">
                                <dt class="font-sans text-sm text-muted">Berat &amp; kadar</dt>
                                <dd class="font-mono text-sm font-medium tabular-nums text-ink">
                                    {{ rtrim(rtrim(number_format((float) $transaction->weight_gram, 2, ',', '.'), '0'), ',') }} gram • {{ $transaction->karat }}K
                                </dd>
                            </div>
                        @else
                            <div class="flex items-center justify-between gap-4 py-3">
                                <dt class="font-sans text-sm text-muted">Harga pasar</dt>
                                <dd class="font-mono text-sm font-medium tabular-nums text-ink">{{ $formatRp($transaction->market_value) }}</dd>
                            </div>
                        @endif
                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="font-sans text-sm text-muted">Nilai taksiran</dt>
                            <dd class="font-mono text-sm font-semibold tabular-nums text-ink">{{ $formatRp($transaction->appraisal_value) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="font-sans text-sm text-muted">Pinjaman diminta</dt>
                            <dd class="font-mono text-sm font-semibold tabular-nums text-ink">{{ $formatRp($transaction->loan_amount) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="font-sans text-sm text-muted">Tenor</dt>
                            <dd class="font-mono text-sm font-medium tabular-nums text-ink">{{ $transaction->tenor_months }} bulan</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4 py-3">
                            <dt class="font-sans text-sm text-muted">Lokasi brankas</dt>
                            <dd class="font-mono text-sm font-semibold tabular-nums text-brand-navy">{{ $transaction->vault_code ?? 'Belum disimpan' }}</dd>
                        </div>
                    </dl>
                </x-card>

                <x-card padding="lg">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h2 class="font-display text-lg font-semibold text-ink">Foto Barang</h2>
                            <p class="mt-1 font-sans text-sm text-muted">Periksa kesesuaian foto dengan deskripsi barang.</p>
                        </div>
                        <x-badge color="neutral" :label="$transaction->photos->count().' foto'" />
                    </div>

                    @if ($transaction->photos->isNotEmpty())
                        <div class="mt-5 grid gap-3 sm:grid-cols-2">
                            @foreach ($transaction->photos as $photo)
                                <div class="group relative overflow-hidden rounded-xl border border-line bg-canvas {{ $loop->first ? 'sm:col-span-2' : '' }}">
                                    <img
                                        src="{{ asset($photo->path) }}"
                                        alt="Foto {{ $transaction->item_name }} {{ $loop->iteration }}"
                                        class="w-full object-cover transition duration-500 group-hover:scale-[1.02] {{ $loop->first ? 'aspect-[16/9]' : 'aspect-square' }}"
                                        @if (! $loop->first) style="object-position: {{ $loop->iteration === 2 ? '45% 30%' : '70% 65%' }}; transform: scale(1.2);" @endif
                                    >
                                    <span class="absolute left-3 top-3 rounded-full bg-ink/65 px-2 py-0.5 font-mono text-[10px] font-semibold tabular-nums text-white">
                                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="mt-5 flex flex-col items-center justify-center rounded-xl border border-dashed border-line bg-canvas px-6 py-10 text-center">
                            <svg class="h-8 w-8 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.5-4.5a1 1 0 011.4 0L14 15.5m0 0l1.6-1.6a1 1 0 011.4 0L20 16.5M4 5h16v14H4z" />
                            </svg>
                            <p class="mt-2 font-sans text-sm font-medium text-ink">Belum ada foto barang</p>
                            <p class="mt-1 font-sans text-xs text-muted">Minta nasabah melengkapi foto saat verifikasi fisik di kantor.</p>
                        </div>
                    @endif
                </x-card>
            </div>

            <aside class="min-w-0 space-y-6 xl:sticky xl:top-24">
                @if ($isPending)
                    <x-card padding="lg" class="border-t-4 border-t-brand-yellow">
                        <h2 class="font-display text-lg font-semibold text-ink">Form Taksiran Final</h2>
                        <p class="mt-1 font-sans text-sm leading-relaxed text-muted">
                            Tetapkan nilai taksiran dan nominal pinjaman sebelum menyetujui pengajuan.
                        </p>

                        <form x-on:submit.prevent class="mt-5 space-y-4">
                            <x-input
                                name="appraisal_value"
                                type="number"
                                min="0"
                                step="1000"
                                label="Nilai taksiran final (Rp)"
                                :value="$transaction->appraisal_value"
                                prefix="Rp"
                                mono
                                required
                                hint="Nilai taksiran mengunci perhitungan bunga dan denda."
                            />

                            <x-input
                                name="loan_amount"
                                type="number"
                                min="0"
                                step="1000"
                                label="Nominal pinjaman disetujui (Rp)"
                                :value="$transaction->loan_amount"
                                prefix="Rp"
                                mono
                                required
                                :hint="'Maksimal '.$formatRp($ltvLimit).' berdasarkan batas LTV kategori.'"
                            />

                            <x-input
                                name="vault_code"
                                label="Kode penyimpanan brankas"
                                :value="$transaction->vault_code ?? ''"
                                placeholder="Contoh: BRK-A04"
                                mono
                                required
                                hint="Wajib diisi agar barang tercatat di brankas saat dana dicairkan."
                            />

                            <div>
                                <label for="officer_note" class="mb-1.5 block text-sm font-medium text-ink">Catatan petugas</label>
                                <textarea
                                    id="officer_note"
                                    name="officer_note"
                                    rows="3"
                                    placeholder="Catatan kondisi fisik barang atau hasil pemeriksaan."
                                    class="block w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 font-sans text-sm text-ink shadow-sm placeholder:text-muted/60 transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                                ></textarea>
                            </div>

                            <div class="grid grid-cols-2 gap-2 pt-1">
                                <x-button variant="emerald" type="submit" class="w-full">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Setujui
                                </x-button>
                                <x-button
                                    variant="coral"
                                    type="button"
                                    class="w-full"
                                    x-on:click="$dispatch('open-modal', 'tolak-transaksi')"
                                >
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    Tolak
                                </x-button>
                            </div>

                            <p class="font-sans text-[11px] leading-relaxed text-muted">
                                Persetujuan akan mengubah status menjadi <span class="font-semibold text-ink">Aktif</span> dan mengisi tanggal cair serta jatuh tempo.
                            </p>
                        </form>
                    </x-card>
                @else
                    <x-card padding="lg">
                        <div class="flex items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $transaction->status === 'rejected' ? 'bg-red-50 text-red-600' : 'bg-emerald-50 text-emerald-600' }}">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.6-4.4A11.9 11.9 0 0112 21a11.9 11.9 0 01-8.6-13.4A11.9 11.9 0 0112 3a11.9 11.9 0 018.6 3.6z" />
                                </svg>
                            </span>
                            <div>
                                <h2 class="font-display text-lg font-semibold text-ink">
                                    {{ $transaction->status === 'rejected' ? 'Pengajuan Ditolak' : 'Transaksi Sudah Diverifikasi' }}
                                </h2>
                                <p class="mt-1 font-sans text-sm text-muted">
                                    {{ $transaction->status === 'rejected'
                                        ? 'Pengajuan ini tidak dapat diverifikasi ulang.'
                                        : 'Nilai taksiran dan perhitungan bunga sudah dikunci pada transaksi.' }}
                                </p>
                            </div>
                        </div>

                        <dl class="mt-5 divide-y divide-line">
                            <div class="flex items-center justify-between gap-4 py-3">
                                <dt class="font-sans text-sm text-muted">Taksiran final</dt>
                                <dd class="font-mono text-sm font-semibold tabular-nums text-ink">{{ $formatRp($transaction->appraisal_value) }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 py-3">
                                <dt class="font-sans text-sm text-muted">Pinjaman disetujui</dt>
                                <dd class="font-mono text-sm font-semibold tabular-nums text-ink">{{ $formatRp($transaction->loan_amount) }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 py-3">
                                <dt class="font-sans text-sm text-muted">Bunga</dt>
                                <dd class="font-mono text-sm font-semibold tabular-nums text-ink">{{ $formatRp($transaction->interest_amount) }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 py-3">
                                <dt class="font-sans text-sm text-muted">Total tagihan</dt>
                                <dd class="font-mono text-sm font-bold tabular-nums text-ink">{{ $formatRp($transaction->total_due) }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4 py-3">
                                <dt class="font-sans text-sm text-muted">Diverifikasi</dt>
                                <dd class="font-mono text-xs font-medium tabular-nums text-ink">{{ $formatDateTime($transaction->verified_at) }}</dd>
                            </div>
                            @if ($transaction->due_date)
                                <div class="flex items-center justify-between gap-4 py-3">
                                    <dt class="font-sans text-sm text-muted">Jatuh tempo</dt>
                                    <dd class="font-mono text-xs font-medium tabular-nums text-ink">{{ $formatDate($transaction->due_date) }}</dd>
                                </div>
                            @endif
                        </dl>

                        @if ($transaction->status === 'overdue')
                            <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4">
                                <p class="font-sans text-xs font-semibold uppercase tracking-wide text-red-700">Tindak lanjut jatuh tempo</p>
                                <p class="mt-1 font-sans text-xs leading-relaxed text-red-700">
                                    Pinjaman telah melewati jatuh tempo {{ $transaction->days_late }} hari. Jika tidak dilunasi, tandai barang siap lelang atau blacklist nasabah.
                                </p>
                                <div class="mt-3 flex flex-wrap gap-2">
                                    <x-button variant="coral" size="sm" type="button" x-on:click="alert('Status akan diubah ke Siap Lelang setelah terhubung ke backend.')">
                                        Tandai Siap Lelang
                                    </x-button>
                                </div>
                            </div>
                        @elseif ($transaction->status === 'completed')
                            <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                                <p class="font-sans text-xs font-semibold uppercase tracking-wide text-emerald-700">Status barang</p>
                                <p class="mt-1 font-sans text-xs leading-relaxed text-emerald-700">
                                    Pinjaman sudah lunas. Barang jaminan telah dikeluarkan dari brankas dan dikembalikan kepada nasabah.
                                </p>
                            </div>
                        @endif

                        @if ($transaction->rejection_reason)
                            <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4">
                                <p class="font-sans text-xs font-semibold uppercase tracking-wide text-red-700">Alasan penolakan</p>
                                <p class="mt-2 font-sans text-sm leading-relaxed text-red-700">{{ $transaction->rejection_reason }}</p>
                            </div>
                        @endif

                        @if ($transaction->officer_note)
                            <div class="mt-4 rounded-xl border border-brand-navy/10 bg-brand-navy/5 p-4">
                                <p class="font-sans text-xs font-semibold uppercase tracking-wide text-brand-navy">Catatan petugas</p>
                                <p class="mt-2 font-sans text-sm leading-relaxed text-muted">{{ $transaction->officer_note }}</p>
                            </div>
                        @endif
                    </x-card>
                @endif

                @if ($transaction->status !== 'rejected')
                    <x-card padding="lg">
                        <h2 class="font-display text-lg font-semibold text-ink">Ringkasan Pinjaman</h2>
                        @if ($isPending)
                            <p class="mt-1 font-sans text-xs text-muted">Estimasi berdasarkan nilai taksiran awal dan tenor pengajuan.</p>
                        @endif

                        <dl class="mt-4 space-y-3">
                            <div class="flex items-start justify-between gap-4">
                                <dt class="font-sans text-sm text-muted">Pinjaman pokok</dt>
                                <dd class="text-right font-mono text-sm font-semibold tabular-nums text-ink">{{ $formatRp($transaction->loan_amount) }}</dd>
                            </div>
                            <div class="flex items-start justify-between gap-4">
                                <dt class="font-sans text-sm text-muted">Bunga {{ number_format((float) $transaction->interest_rate, 1, ',', '.') }}% / bulan</dt>
                                <dd class="text-right font-mono text-sm font-semibold tabular-nums text-ink">{{ $formatRp($transaction->interest_amount) }}</dd>
                            </div>
                            <div class="flex items-start justify-between gap-4">
                                <dt class="font-sans text-sm text-muted">Biaya admin</dt>
                                <dd class="text-right font-mono text-sm font-semibold tabular-nums text-ink">{{ $formatRp($transaction->admin_fee) }}</dd>
                            </div>
                            <div class="flex items-start justify-between gap-4 border-t border-line pt-3">
                                <dt class="font-sans text-sm font-semibold text-brand-navy">Total tagihan</dt>
                                <dd class="text-right font-mono text-base font-bold tabular-nums text-brand-navy">{{ $formatRp($transaction->total_due) }}</dd>
                            </div>
                            @if ($transaction->late_fee_running > 0)
                                <div class="flex items-start justify-between gap-4">
                                    <dt class="font-sans text-sm text-muted">Denda berjalan</dt>
                                    <dd class="text-right font-mono text-sm font-semibold tabular-nums text-red-600">{{ $formatRp($transaction->late_fee_running) }}</dd>
                                </div>
                            @endif
                            @if ($showPaymentSummary)
                                <div class="flex items-start justify-between gap-4">
                                    <dt class="font-sans text-sm text-muted">Total pembayaran</dt>
                                    <dd class="text-right font-mono text-sm font-semibold tabular-nums text-emerald-700">{{ $formatRp($paidTotal) }}</dd>
                                </div>
                                <div>
                                    <div class="flex items-center justify-between gap-3 font-sans text-xs text-muted">
                                        <span>Terbayar</span>
                                        <span class="font-mono tabular-nums">{{ $paidPercent }}%</span>
                                    </div>
                                    <div class="mt-2 h-2 overflow-hidden rounded-full bg-canvas">
                                        <div class="h-full rounded-full bg-emerald-500 transition-all duration-500" style="width: {{ $paidPercent }}%"></div>
                                    </div>
                                </div>
                                <div class="flex items-start justify-between gap-4 border-t border-line pt-3">
                                    <dt class="font-sans text-sm font-semibold text-ink">Sisa tagihan</dt>
                                    <dd class="text-right font-mono text-base font-bold tabular-nums text-ink">{{ $formatRp($remaining) }}</dd>
                                </div>
                            @endif
                        </dl>
                    </x-card>
                @endif
            </aside>
        </div>
    </div>

    <x-modal name="tolak-transaksi" maxWidth="lg">
        <div class="flex items-start justify-between gap-4 border-b border-line px-6 py-5">
            <div>
                <h2 class="font-display text-lg font-semibold text-ink">Tolak Pengajuan</h2>
                <p class="mt-1 font-sans text-sm text-muted">Alasan penolakan wajib diisi dan akan tampil pada detail transaksi nasabah.</p>
            </div>
            <button type="button" x-on:click="$dispatch('close-modal', 'tolak-transaksi')" class="rounded-lg p-1.5 text-muted transition hover:bg-canvas hover:text-ink" aria-label="Tutup modal">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form x-on:submit.prevent="$dispatch('close-modal', 'tolak-transaksi')" class="px-6 py-5">
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3">
                <p class="font-sans text-sm leading-relaxed text-red-700">
                    Transaksi <span class="font-mono text-xs font-semibold tabular-nums">{{ $transaction->code }}</span> akan berstatus <span class="font-semibold">Ditolak</span> dan tidak dapat diverifikasi ulang.
                </p>
            </div>

            <div class="mt-4">
                <label for="rejection_reason" class="mb-1.5 block text-sm font-medium text-ink">
                    Alasan penolakan <span class="text-brand-orange">*</span>
                </label>
                <textarea
                    id="rejection_reason"
                    name="rejection_reason"
                    rows="4"
                    required
                    placeholder="Contoh: Nilai taksiran di bawah nominal pinjaman yang diminta."
                    class="block w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 font-sans text-sm text-ink shadow-sm placeholder:text-muted/60 transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                ></textarea>
                <p class="mt-1.5 font-sans text-xs text-muted">Jelaskan alasan secara jelas agar nasabah dapat memperbaiki pengajuannya.</p>
            </div>

            <div class="mt-6 flex flex-col-reverse gap-2 border-t border-line pt-5 sm:flex-row sm:justify-end">
                <x-button variant="outline" type="button" x-on:click="$dispatch('close-modal', 'tolak-transaksi')">Batal</x-button>
                <x-button variant="coral" type="submit">Tolak Pengajuan</x-button>
            </div>
        </form>
    </x-modal>
@endsection
