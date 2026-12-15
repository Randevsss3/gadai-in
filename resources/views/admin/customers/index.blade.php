@extends('layouts.admin')

@section('title', 'Manajemen Pelanggan')
@section('breadcrumb', 'Panel Admin / Pelanggan')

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
        $customerRows = $customers
            ->values()
            ->map(fn ($customer) => [
                'id' => $customer->id,
                'name' => $customer->name,
                'nik' => $customer->nik,
                'email' => $customer->email,
                'phone' => $customer->phone,
                'address' => $customer->address,
                'is_active' => $customer->is_active,
                'is_blacklisted' => (bool) ($customer->is_blacklisted ?? false),
                'registered' => $formatDate($customer->created_at),
            ])
            ->all();
    @endphp

    <div
        class="space-y-6"
        x-data="{
            search: '',
            page: 1,
            perPage: 10,
            rows: @js($customerRows),
            formOpen: false,
            formMode: 'create',
            editingId: null,
            deleting: null,
            form: { name: '', nik: '', email: '', phone: '', address: '', is_blacklisted: false },
            get filtered() {
                const keyword = this.search.trim().toLowerCase();

                return this.rows.filter((row) => keyword === ''
                    || row.name.toLowerCase().includes(keyword)
                    || (row.nik || '').toLowerCase().includes(keyword)
                    || row.phone.toLowerCase().includes(keyword));
            },
            get totalPages() {
                return Math.max(1, Math.ceil(this.filtered.length / this.perPage));
            },
            get pageNumbers() {
                return Array.from({ length: this.totalPages }, (_, index) => index + 1);
            },
            get paginated() {
                const start = (this.page - 1) * this.perPage;

                return this.filtered.slice(start, start + this.perPage);
            },
            get showingFrom() {
                return this.filtered.length === 0 ? 0 : (this.page - 1) * this.perPage + 1;
            },
            get showingTo() {
                return Math.min(this.page * this.perPage, this.filtered.length);
            },
            goToPage(page) {
                if (page >= 1 && page <= this.totalPages) {
                    this.page = page;
                }
            },
            openCreate() {
                this.formMode = 'create';
                this.editingId = null;
                this.form = { name: '', nik: '', email: '', phone: '', address: '', is_blacklisted: false };
                this.$dispatch('open-modal', 'customer-form');
            },
            openEdit(row) {
                this.formMode = 'edit';
                this.editingId = row.id;
                this.form = {
                    name: row.name,
                    nik: row.nik || '',
                    email: row.email || '',
                    phone: row.phone,
                    address: row.address || '',
                    is_blacklisted: Boolean(row.is_blacklisted),
                };
                this.$dispatch('open-modal', 'customer-form');
            },
            submitForm() {
                this.formOpen = false;
            },
            askDelete(row) {
                this.deleting = row;
                this.$dispatch('open-modal', 'customer-delete');
            },
            confirmDelete() {
                this.deleting = null;
            },
        }"
    >
        <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
            <div>
                <p class="font-sans text-xs font-semibold uppercase tracking-[0.16em] text-brand-orange">Data nasabah</p>
                <h1 class="mt-2 font-display text-2xl font-bold tracking-tight text-ink sm:text-3xl">Manajemen Pelanggan</h1>
                <p class="mt-2 max-w-2xl font-sans text-sm leading-relaxed text-muted">
                    Cari nasabah berdasarkan nama, NIK, atau nomor HP, lalu kelola data pribadi mereka.
                </p>
            </div>

            <x-button variant="navy" x-on:click="openCreate()">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                </svg>
                Tambah Data
            </x-button>
        </div>

        <div class="rounded-2xl border border-line bg-surface p-4 shadow-card">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="relative w-full sm:max-w-md">
                    <label for="customer_search" class="sr-only">Cari pelanggan</label>
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-muted">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 20l-3.5-3.5" />
                        </svg>
                    </span>
                    <input
                        id="customer_search"
                        type="search"
                        x-model="search"
                        x-on:input="page = 1"
                        placeholder="Cari nama, NIK, atau nomor HP..."
                        class="block w-full rounded-xl border border-line bg-surface py-2.5 pl-10 pr-3.5 font-sans text-sm text-ink shadow-sm placeholder:text-muted/60 transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                    >
                </div>

                <p class="font-sans text-xs text-muted">
                    Total <span class="font-mono font-semibold tabular-nums text-ink" x-text="filtered.length"></span> nasabah terdaftar
                </p>
            </div>
        </div>

        <div class="space-y-3">
            <x-table :head="['Nasabah', 'NIK', 'No. HP', 'Alamat', 'Terdaftar', 'Status', '']">
                <template x-for="row in paginated" :key="row.id">
                    <tr class="transition hover:bg-canvas/70">
                        <td class="whitespace-nowrap px-4 py-4">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-navy/10 font-display text-xs font-bold text-brand-navy" x-text="row.name.substring(0, 2).toUpperCase()"></span>
                                <div class="min-w-0">
                                    <p class="font-sans text-sm font-medium text-ink" x-text="row.name"></p>
                                    <p class="mt-0.5 font-sans text-xs text-muted" x-text="row.email"></p>
                                </div>
                            </div>
                        </td>
                        <td class="whitespace-nowrap px-4 py-4">
                            <p class="font-mono text-xs tabular-nums text-ink" x-text="row.nik || '—'"></p>
                        </td>
                        <td class="whitespace-nowrap px-4 py-4">
                            <p class="font-mono text-xs tabular-nums text-ink" x-text="row.phone"></p>
                        </td>
                        <td class="min-w-[220px] px-4 py-4">
                            <p class="max-w-[240px] truncate font-sans text-sm text-muted" x-text="row.address || '—'" :title="row.address"></p>
                        </td>
                        <td class="whitespace-nowrap px-4 py-4">
                            <p class="font-mono text-xs tabular-nums text-ink" x-text="row.registered || ''"></p>
                        </td>
                        <td class="whitespace-nowrap px-4 py-4">
                            <span
                                class="inline-flex items-center rounded-full border px-2.5 py-1 font-sans text-xs font-semibold"
                                x-bind:class="row.is_blacklisted
                                    ? 'border-red-200 bg-red-50 text-red-700'
                                    : (row.is_active ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-line bg-canvas text-muted')"
                                x-text="row.is_blacklisted ? 'Blacklist' : (row.is_active ? 'Aktif' : 'Nonaktif')"
                            ></span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-4 text-right">
                            <div class="flex items-center justify-end gap-1.5">
                                <button
                                    type="button"
                                    x-on:click="openEdit(row)"
                                    class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-line bg-surface px-3 font-sans text-xs font-semibold text-brand-navy transition hover:border-brand-navy/30 hover:bg-canvas"
                                >
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 4h4a2 2 0 012 2v14M3 20l4-1 11-11a2 2 0 00-3-3L4 16l-1 4z" />
                                    </svg>
                                    Edit
                                </button>
                                <button
                                    type="button"
                                    x-on:click="askDelete(row)"
                                    class="inline-flex h-9 items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-3 font-sans text-xs font-semibold text-red-700 transition hover:border-red-300 hover:bg-red-100"
                                >
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3" />
                                    </svg>
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                </template>

                <tr x-show="filtered.length === 0" x-cloak>
                    <td colspan="7" class="px-4 py-12 text-center">
                        <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-canvas text-muted">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <circle cx="11" cy="11" r="7" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 20l-3.5-3.5" />
                            </svg>
                        </span>
                        <p class="mt-3 font-sans text-sm font-medium text-ink">Pelanggan tidak ditemukan</p>
                        <p class="mt-1 font-sans text-xs text-muted">Coba kata kunci nama, NIK, atau nomor HP lain.</p>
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
                    <span class="font-mono font-semibold tabular-nums text-ink" x-text="filtered.length"></span>
                    nasabah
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
                Nasabah yang masih memiliki transaksi <span class="font-semibold text-ink">aktif</span> atau <span class="font-semibold text-ink">jatuh tempo</span> tidak dapat dihapus. Penghapusan menggunakan soft delete dan memerlukan konfirmasi.
            </p>
        </div>

        <x-modal name="customer-form" maxWidth="2xl">
            <div>
                <div class="flex items-start justify-between gap-4 border-b border-line px-6 py-5">
                    <div>
                        <h2 class="font-display text-lg font-semibold text-ink" x-text="formMode === 'edit' ? 'Edit Data Pelanggan' : 'Tambah Pelanggan'"></h2>
                        <p class="mt-1 font-sans text-sm text-muted">Lengkapi data diri nasabah sesuai dokumen identitas.</p>
                    </div>
                    <button type="button" x-on:click="$dispatch('close-modal', 'customer-form')" class="rounded-lg p-1.5 text-muted transition hover:bg-canvas hover:text-ink" aria-label="Tutup modal">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form x-on:submit.prevent="submitForm(); $dispatch('close-modal', 'customer-form')" class="px-6 py-5">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-input name="name" label="Nama lengkap" x-model="form.name" placeholder="Nama sesuai KTP" required />
                        <x-input name="nik" label="NIK" x-model="form.nik" maxlength="16" placeholder="16 digit angka" mono required />
                        <x-input name="email" type="email" label="Email (opsional)" x-model="form.email" placeholder="nama@email.com" />
                        <x-input name="phone" type="tel" label="No. HP" x-model="form.phone" maxlength="14" placeholder="08xxxxxxxxxx" mono required />
                        <div class="sm:col-span-2">
                            <label for="customer_address" class="mb-1.5 block text-sm font-medium text-ink">Alamat <span class="text-brand-orange">*</span></label>
                            <textarea
                                id="customer_address"
                                name="address"
                                rows="2"
                                x-model="form.address"
                                required
                                placeholder="Alamat lengkap domisili nasabah."
                                class="block w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 font-sans text-sm text-ink shadow-sm placeholder:text-muted/60 transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                            ></textarea>
                        </div>
                        <div class="sm:col-span-2" x-show="formMode === 'edit'" x-cloak>
                            <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-red-200 bg-red-50/70 px-4 py-3">
                                <input type="checkbox" name="is_blacklisted" x-model="form.is_blacklisted" class="mt-0.5 h-4 w-4 rounded border-red-300 text-red-600 focus:ring-red-500">
                                <span>
                                    <span class="block font-sans text-sm font-semibold text-red-800">Tandai Nasabah Blacklist</span>
                                    <span class="block font-sans text-xs text-red-700">Nasabah yang masuk blacklist tidak dapat mengajukan gadai baru di outlet.</span>
                                </span>
                            </label>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-col-reverse gap-2 border-t border-line pt-5 sm:flex-row sm:justify-end">
                        <x-button variant="outline" type="button" x-on:click="$dispatch('close-modal', 'customer-form')">Batal</x-button>
                        <x-button variant="navy" type="submit" x-text="formMode === 'edit' ? 'Simpan Perubahan' : 'Simpan Pelanggan'"></x-button>
                    </div>
                </form>
            </div>
        </x-modal>

        <x-modal name="customer-delete" maxWidth="md">
            <div class="px-6 py-6">
                <div class="flex items-start gap-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-red-50 text-red-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 4.2L2.8 17.3A1.8 1.8 0 004.4 20h15.2a1.8 1.8 0 001.6-2.7L13.7 4.2a1.9 1.9 0 00-3.4 0z" />
                        </svg>
                    </span>
                    <div>
                        <h2 class="font-display text-lg font-semibold text-ink">Hapus Pelanggan</h2>
                        <p class="mt-1 font-sans text-sm leading-relaxed text-muted">
                            Yakin ingin menghapus data <span class="font-semibold text-ink" x-text="deleting ? deleting.name : ''"></span>?
                            Tindakan ini memakai soft delete dan dapat dipulihkan oleh admin.
                        </p>
                    </div>
                </div>

                <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <x-button variant="outline" type="button" x-on:click="$dispatch('close-modal', 'customer-delete')">Batal</x-button>
                    <x-button variant="danger" type="button" x-on:click="confirmDelete(); $dispatch('close-modal', 'customer-delete')">Ya, Hapus</x-button>
                </div>
            </div>
        </x-modal>
    </div>
@endsection
