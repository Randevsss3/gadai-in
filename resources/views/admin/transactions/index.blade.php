@extends('layouts.admin')

@section('title', 'Manajemen Transaksi')
@section('breadcrumb', 'Panel Admin / Transaksi')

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
        $rowData = $transactions
            ->values()
            ->map(fn ($transaction) => [
                'code' => $transaction->code,
                'name' => $transaction->user->name,
                'item' => $transaction->item_name,
                'status' => $transaction->status,
            ])
            ->all();
    @endphp

    <div
        class="space-y-6"
        x-data="{
            search: '',
            status: '',
            page: 1,
            perPage: 10,
            rows: @js($rowData),
            get filteredIndices() {
                const keyword = this.search.trim().toLowerCase();

                return this.rows
                    .map((row, index) => ({ row, index }))
                    .filter(({ row }) => {
                        const matchesKeyword = keyword === ''
                            || row.code.toLowerCase().includes(keyword)
                            || row.name.toLowerCase().includes(keyword)
                            || row.item.toLowerCase().includes(keyword);
                        const matchesStatus = this.status === '' || row.status === this.status;

                        return matchesKeyword && matchesStatus;
                    })
                    .map(({ index }) => index);
            },
            get totalPages() {
                return Math.max(1, Math.ceil(this.filteredIndices.length / this.perPage));
            },
            get pageNumbers() {
                return Array.from({ length: this.totalPages }, (_, index) => index + 1);
            },
            get paginatedIndices() {
                const start = (this.page - 1) * this.perPage;

                return this.filteredIndices.slice(start, start + this.perPage);
            },
            get showingFrom() {
                return this.filteredIndices.length === 0 ? 0 : (this.page - 1) * this.perPage + 1;
            },
            get showingTo() {
                return Math.min(this.page * this.perPage, this.filteredIndices.length);
            },
            isVisible(index) {
                return this.paginatedIndices.includes(index);
            },
            goToPage(page) {
                if (page >= 1 && page <= this.totalPages) {
                    this.page = page;
                }
            },
            resetFilters() {
                this.search = '';
                this.status = '';
                this.page = 1;
            },
        }"
    >
        <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
            <div>
                <p class="font-sans text-xs font-semibold uppercase tracking-[0.16em] text-brand-orange">Operasional gadai</p>
                <h1 class="mt-2 font-display text-2xl font-bold tracking-tight text-ink sm:text-3xl">Manajemen Transaksi</h1>
                <p class="mt-2 max-w-2xl font-sans text-sm leading-relaxed text-muted">
                    Input transaksi gadai dari berkas nasabah di outlet, lakukan taksiran barang, cetak Surat Gadai, dan pantau status jatuh tempo.
                </p>
            </div>

            <x-button
                variant="navy"
                x-data
                x-on:click="$dispatch('open-modal', 'transaksi-walkin')"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                </svg>
                Tambah Data
            </x-button>
        </div>

        <div class="rounded-2xl border border-line bg-surface p-4 shadow-card">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div class="relative w-full lg:max-w-md">
                    <label for="transaction_search" class="sr-only">Cari transaksi</label>
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-muted">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 20l-3.5-3.5" />
                        </svg>
                    </span>
                    <input
                        id="transaction_search"
                        type="search"
                        x-model="search"
                        x-on:input="page = 1"
                        placeholder="Cari kode transaksi, nama nasabah, atau barang..."
                        class="block w-full rounded-xl border border-line bg-surface py-2.5 pl-10 pr-3.5 font-sans text-sm text-ink shadow-sm placeholder:text-muted/60 transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                    >
                </div>

                <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                    <div class="relative">
                        <label for="transaction_status" class="sr-only">Filter status</label>
                        <select
                            id="transaction_status"
                            x-model="status"
                            x-on:change="page = 1"
                            class="block w-full appearance-none rounded-xl border border-line bg-surface py-2.5 pl-3.5 pr-9 font-sans text-sm font-medium text-ink shadow-sm transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20 sm:w-56"
                        >
                            <option value="">Semua status</option>
                            <option value="pending">Menunggu Verifikasi</option>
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

                    <x-button variant="outline" size="sm" x-on:click="resetFilters()">
                        Reset
                    </x-button>
                </div>
            </div>
        </div>

        <div class="space-y-3">
            <x-table :head="['Kode Transaksi', 'Nasabah', 'Barang', 'Pinjaman', 'Jatuh Tempo', 'Status', '']">
                @foreach ($transactions as $transaction)
                    <tr
                        x-show="isVisible({{ $loop->index }})"
                        x-cloak
                        class="transition hover:bg-canvas/70"
                    >
                        <td class="whitespace-nowrap px-4 py-4">
                            <a href="{{ route('admin.transactions.show', $transaction->code) }}" class="font-mono text-xs font-semibold tabular-nums text-brand-navy transition hover:text-brand-orange">
                                {{ $transaction->code }}
                            </a>
                            <p class="mt-0.5 font-mono text-[11px] tabular-nums text-muted">{{ $formatDate($transaction->created_at) }}</p>
                        </td>
                        <td class="whitespace-nowrap px-4 py-4">
                            <p class="font-sans text-sm font-medium text-ink">{{ $transaction->user->name }}</p>
                            <p class="mt-0.5 font-mono text-[11px] tabular-nums text-muted">{{ $transaction->user->phone }}</p>
                        </td>
                        <td class="min-w-[190px] px-4 py-4">
                            <p class="whitespace-nowrap font-sans text-sm text-ink">{{ $transaction->item_name }}</p>
                            <p class="mt-0.5 whitespace-nowrap font-sans text-xs text-muted">{{ $transaction->category->name }}</p>
                        </td>
                        <td class="whitespace-nowrap px-4 py-4 text-right">
                            <p class="font-mono text-sm font-semibold tabular-nums text-ink">{{ $formatRp($transaction->loan_amount) }}</p>
                            <p class="mt-0.5 font-mono text-[11px] tabular-nums text-muted">Total {{ $formatRp($transaction->total_due) }}</p>
                        </td>
                        <td class="whitespace-nowrap px-4 py-4">
                            <p class="font-mono text-xs font-medium tabular-nums {{ $transaction->due_date ? 'text-ink' : 'text-muted' }}">
                                {{ $formatDate($transaction->due_date) }}
                            </p>
                            <p class="mt-0.5 font-sans text-[11px] {{ $transaction->status === 'overdue' ? 'font-semibold text-red-600' : 'text-muted' }}">
                                @if ($transaction->status === 'overdue')
                                    Terlambat {{ $transaction->days_late }} hari
                                @elseif ($transaction->due_date)
                                    {{ $transaction->tenor_months }} bulan tenor
                                @else
                                    {{ $transaction->status === 'pending' ? 'Belum ditetapkan' : 'Tidak ada jatuh tempo' }}
                                @endif
                            </p>
                        </td>
                        <td class="whitespace-nowrap px-4 py-4">
                            <x-badge :status="$transaction->status" />
                        </td>
                        <td class="whitespace-nowrap px-4 py-4 text-right">
                            <a
                                href="{{ route('admin.transactions.show', $transaction->code) }}"
                                class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-line bg-surface px-3 font-sans text-xs font-semibold transition hover:border-brand-navy/30 hover:bg-canvas {{ $transaction->status === 'pending' ? 'text-brand-navy' : 'text-muted' }}"
                            >
                                {{ $transaction->status === 'pending' ? 'Verifikasi' : 'Detail' }}
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </td>
                    </tr>
                @endforeach

                <tr x-show="filteredIndices.length === 0" x-cloak>
                    <td colspan="7" class="px-4 py-12 text-center">
                        <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-canvas text-muted">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <circle cx="11" cy="11" r="7" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 20l-3.5-3.5" />
                            </svg>
                        </span>
                        <p class="mt-3 font-sans text-sm font-medium text-ink">Transaksi tidak ditemukan</p>
                        <p class="mt-1 font-sans text-xs text-muted">Coba kata kunci lain atau ubah filter status.</p>
                    </td>
                </tr>
            </x-table>

            <div class="flex flex-col gap-3 rounded-xl border border-line bg-surface px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="font-sans text-xs text-muted">
                    Menampilkan
                    <span class="font-mono font-semibold tabular-nums text-ink" x-text="showingFrom"></span>
                    –
                    <span class="font-mono font-semibold tabular-nums text-ink" x-text="showingTo"></span>
                    dari
                    <span class="font-mono font-semibold tabular-nums text-ink" x-text="filteredIndices.length"></span>
                    transaksi
                </p>

                <div class="flex items-center gap-1.5">
                    <button
                        type="button"
                        x-on:click="goToPage(page - 1)"
                        x-bind:disabled="page === 1"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-line bg-surface text-muted transition hover:border-brand-navy/30 hover:text-brand-navy disabled:cursor-not-allowed disabled:opacity-40"
                        aria-label="Halaman sebelumnya"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>

                    <template x-for="pageNumber in pageNumbers" :key="pageNumber">
                        <button
                            type="button"
                            x-on:click="goToPage(pageNumber)"
                            x-text="pageNumber"
                            x-bind:class="pageNumber === page
                                ? 'border-brand-navy bg-brand-navy text-white'
                                : 'border-line bg-surface text-muted hover:border-brand-navy/30 hover:text-brand-navy'"
                            class="inline-flex h-8 min-w-[2rem] items-center justify-center rounded-lg border px-2 font-mono text-xs font-semibold tabular-nums transition"
                        ></button>
                    </template>

                    <button
                        type="button"
                        x-on:click="goToPage(page + 1)"
                        x-bind:disabled="page === totalPages"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-line bg-surface text-muted transition hover:border-brand-navy/30 hover:text-brand-navy disabled:cursor-not-allowed disabled:opacity-40"
                        aria-label="Halaman berikutnya"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div class="flex items-start gap-3 rounded-2xl border border-brand-navy/10 bg-brand-navy/5 p-4">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-navy/10 text-brand-navy">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 4.2L2.8 17.3A1.8 1.8 0 004.4 20h15.2a1.8 1.8 0 001.6-2.7L13.7 4.2a1.9 1.9 0 00-3.4 0z" />
                </svg>
            </span>
            <p class="font-sans text-sm leading-relaxed text-muted">
                Transaksi baru berstatus <span class="font-semibold text-ink">Menunggu Verifikasi</span>. Klik <span class="font-semibold text-ink">Verifikasi / Detail</span> untuk menetapkan taksiran final, mencetak Surat Gadai, menyimpan kode brankas, atau menindaklanjuti pinjaman jatuh tempo.
            </p>
        </div>
    </div>

    <x-modal name="transaksi-walkin" maxWidth="2xl">
        <div x-data="{ categoryType: 'gold' }">
            <div class="flex items-start justify-between gap-4 border-b border-line px-6 py-5">
                <div>
                    <h2 class="font-display text-lg font-semibold text-ink">Input Transaksi Gadai Baru</h2>
                    <p class="mt-1 font-sans text-sm text-muted">Catat berkas nasabah dan barang jaminan yang dibawa ke outlet.</p>
                </div>
                <button type="button" x-on:click="$dispatch('close-modal', 'transaksi-walkin')" class="rounded-lg p-1.5 text-muted transition hover:bg-canvas hover:text-ink" aria-label="Tutup modal">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form x-on:submit.prevent="$dispatch('close-modal', 'transaksi-walkin')" class="px-6 py-5">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="walkin_customer" class="mb-1.5 block text-sm font-medium text-ink">Nasabah <span class="text-brand-orange">*</span></label>
                        <select id="walkin_customer" name="user_id" required class="block w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 font-sans text-sm text-ink shadow-sm transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20">
                            <option value="">Pilih nasabah terdaftar</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->name }} — {{ $customer->nik }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="walkin_category" class="mb-1.5 block text-sm font-medium text-ink">Kategori barang <span class="text-brand-orange">*</span></label>
                        <select
                            id="walkin_category"
                            name="item_category_id"
                            required
                            x-on:change="categoryType = $event.target.selectedOptions[0].dataset.type"
                            class="block w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 font-sans text-sm text-ink shadow-sm transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                        >
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" data-type="{{ $category->type }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <x-input name="item_name" label="Nama / merek barang" placeholder="Contoh: Kalung Emas 22K" required />

                    <div class="sm:col-span-2">
                        <label for="walkin_description" class="mb-1.5 block text-sm font-medium text-ink">Deskripsi kondisi <span class="text-brand-orange">*</span></label>
                        <textarea
                            id="walkin_description"
                            name="item_description"
                            rows="3"
                            maxlength="500"
                            required
                            placeholder="Jelaskan kondisi barang, kelengkapan surat, dan catatan lain."
                            class="block w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 font-sans text-sm text-ink shadow-sm placeholder:text-muted/60 transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                        ></textarea>
                    </div>

                    <template x-if="categoryType === 'gold'">
                        <div class="grid gap-4 sm:col-span-2 sm:grid-cols-2">
                            <x-input name="weight_gram" type="number" step="0.01" min="0.1" label="Berat (gram)" placeholder="10" mono required />
                            <div>
                                <label for="walkin_karat" class="mb-1.5 block text-sm font-medium text-ink">Kadar karat <span class="text-brand-orange">*</span></label>
                                <select id="walkin_karat" name="karat" class="block w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 font-sans text-sm text-ink shadow-sm transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20">
                                    <option value="24">24K</option>
                                    <option value="22">22K</option>
                                    <option value="18">18K</option>
                                    <option value="16">16K</option>
                                </select>
                            </div>
                        </div>
                    </template>

                    <template x-if="categoryType !== 'gold'">
                        <x-input name="market_value" type="number" min="500000" step="1000" label="Perkiraan harga pasar (Rp)" placeholder="5000000" prefix="Rp" mono class="sm:col-span-2" />
                    </template>

                    <div>
                        <label for="walkin_tenor" class="mb-1.5 block text-sm font-medium text-ink">Tenor <span class="text-brand-orange">*</span></label>
                        <select id="walkin_tenor" name="tenor_months" class="block w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 font-sans text-sm text-ink shadow-sm transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20">
                            @for ($month = 1; $month <= 6; $month++)
                                <option value="{{ $month }}">{{ $month }} bulan</option>
                            @endfor
                        </select>
                    </div>

                    <x-input name="loan_amount" type="number" min="100000" step="1000" label="Nominal pinjaman (Rp)" placeholder="4000000" prefix="Rp" mono required />

                    <x-input name="vault_code" label="Kode brankas (opsional)" placeholder="Contoh: BRK-A01" mono class="sm:col-span-2" hint="Bisa diisi sekarang atau saat taksiran disetujui." />
                </div>

                <div class="mt-5 rounded-xl border border-line bg-canvas px-4 py-3">
                    <p class="font-sans text-xs leading-relaxed text-muted">
                        Nilai taksiran final dan persetujuan pinjaman diisi saat verifikasi. Pastikan data nasabah dan barang sudah sesuai.
                    </p>
                </div>

                <div class="mt-6 flex flex-col-reverse gap-2 border-t border-line pt-5 sm:flex-row sm:justify-end">
                    <x-button variant="outline" type="button" x-on:click="$dispatch('close-modal', 'transaksi-walkin')">Batal</x-button>
                    <x-button variant="navy" type="submit">Simpan Transaksi</x-button>
                </div>
            </form>
        </div>
    </x-modal>
@endsection
