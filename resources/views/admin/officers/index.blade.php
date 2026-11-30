@extends('layouts.admin')

@section('title', 'Manajemen Petugas')
@section('breadcrumb', 'Panel Admin / Petugas')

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
        $roleLabels = ['admin' => 'Admin', 'officer' => 'Petugas'];
        $officerRows = $officers
            ->values()
            ->map(fn ($officer) => [
                'id' => $officer->id,
                'name' => $officer->name,
                'nik' => $officer->nik,
                'email' => $officer->email,
                'phone' => $officer->phone,
                'address' => $officer->address,
                'role' => $officer->role,
                'role_label' => $roleLabels[$officer->role] ?? ucfirst($officer->role),
                'is_active' => $officer->is_active,
                'registered' => $formatDate($officer->created_at),
            ])
            ->all();
    @endphp

    <div
        class="space-y-6"
        x-data="{
            search: '',
            formOpen: false,
            formMode: 'create',
            form: { name: '', nik: '', email: '', phone: '', address: '', role: 'officer', is_active: true, password: '' },
            rows: @js($officerRows),
            get filtered() {
                const keyword = this.search.trim().toLowerCase();

                return this.rows.filter((row) => keyword === ''
                    || row.name.toLowerCase().includes(keyword)
                    || row.email.toLowerCase().includes(keyword)
                    || row.phone.toLowerCase().includes(keyword));
            },
            openCreate() {
                this.formMode = 'create';
                this.form = { name: '', nik: '', email: '', phone: '', address: '', role: 'officer', is_active: true, password: '' };
                this.formOpen = true;
            },
            openEdit(row) {
                this.formMode = 'edit';
                this.form = {
                    name: row.name,
                    nik: row.nik || '',
                    email: row.email,
                    phone: row.phone,
                    address: row.address || '',
                    role: row.role,
                    is_active: row.is_active,
                    password: '',
                };
                this.formOpen = true;
            },
            submitForm() {
                this.formOpen = false;
            },
        }"
    >
        <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
            <div>
                <p class="font-sans text-xs font-semibold uppercase tracking-[0.16em] text-brand-orange">Akses staf</p>
                <h1 class="mt-2 font-display text-2xl font-bold tracking-tight text-ink sm:text-3xl">Manajemen Petugas</h1>
                <p class="mt-2 max-w-2xl font-sans text-sm leading-relaxed text-muted">
                    Kelola akun petugas dan admin yang dapat mengakses panel operasional Gadai-In.
                </p>
            </div>

            <x-button variant="navy" x-on:click="openCreate()">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                </svg>
                Tambah Petugas
            </x-button>
        </div>

        <div class="rounded-2xl border border-line bg-surface p-4 shadow-card">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="relative w-full sm:max-w-md">
                    <label for="officer_search" class="sr-only">Cari petugas</label>
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-muted">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 20l-3.5-3.5" />
                        </svg>
                    </span>
                    <input
                        id="officer_search"
                        type="search"
                        x-model="search"
                        placeholder="Cari nama, email, atau nomor HP..."
                        class="block w-full rounded-xl border border-line bg-surface py-2.5 pl-10 pr-3.5 font-sans text-sm text-ink shadow-sm placeholder:text-muted/60 transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                    >
                </div>

                <p class="font-sans text-xs text-muted">
                    Total <span class="font-mono font-semibold tabular-nums text-ink" x-text="filtered.length"></span> akun staf
                </p>
            </div>
        </div>

        <div class="overflow-x-auto rounded-2xl border border-line bg-surface shadow-card">
            <table class="min-w-full divide-y divide-line text-left text-sm">
                <thead class="bg-canvas">
                    <tr>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 text-xs font-semibold uppercase tracking-wide text-muted">Petugas</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 text-xs font-semibold uppercase tracking-wide text-muted">No. HP</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 text-xs font-semibold uppercase tracking-wide text-muted">Peran</th>
                        <th scope="col" class="min-w-[200px] px-4 py-3 text-xs font-semibold uppercase tracking-wide text-muted">Alamat</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 text-xs font-semibold uppercase tracking-wide text-muted">Terdaftar</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 text-xs font-semibold uppercase tracking-wide text-muted">Status</th>
                        <th scope="col" class="whitespace-nowrap px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-muted">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-line">
                    <template x-for="row in filtered" :key="row.id">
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
                                <p class="font-mono text-xs tabular-nums text-ink" x-text="row.phone"></p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4">
                                <span
                                    class="inline-flex items-center rounded-full border px-2.5 py-1 font-sans text-xs font-semibold"
                                    x-bind:class="row.role === 'admin' ? 'border-brand-yellow/60 bg-brand-yellow/20 text-ink' : 'border-brand-navy/20 bg-brand-navy/10 text-brand-navy'"
                                    x-text="row.role_label"
                                ></span>
                            </td>
                            <td class="min-w-[200px] px-4 py-4">
                                <p class="max-w-[220px] truncate font-sans text-sm text-muted" x-text="row.address || '—'" :title="row.address"></p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4">
                                <p class="font-mono text-xs tabular-nums text-ink" x-text="row.registered"></p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4">
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 font-sans text-xs font-semibold"
                                    x-bind:class="row.is_active ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-line bg-canvas text-muted'"
                                >
                                    <span class="h-1.5 w-1.5 rounded-full" x-bind:class="row.is_active ? 'bg-emerald-500' : 'bg-muted/50'"></span>
                                    <span x-text="row.is_active ? 'Aktif' : 'Nonaktif'"></span>
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 text-right">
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
                            <p class="mt-3 font-sans text-sm font-medium text-ink">Petugas tidak ditemukan</p>
                            <p class="mt-1 font-sans text-xs text-muted">Coba kata kunci lain atau tambah petugas baru.</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="flex items-start gap-3 rounded-2xl border border-brand-navy/10 bg-brand-navy/5 p-4">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-navy/10 text-brand-navy">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v5c0 4.5-3 8.5-7 10-4-1.5-7-5.5-7-10V6l7-3z" />
                </svg>
            </span>
            <p class="font-sans text-sm leading-relaxed text-muted">
                Petugas yang <span class="font-semibold text-ink">nonaktif</span> tidak dapat login ke panel admin. Nonaktifkan akun alih-alih menghapusnya agar riwayat transaksi tetap tercatat.
            </p>
        </div>

        <x-modal name="officer-form" maxWidth="2xl">
            <div>
                <div class="flex items-start justify-between gap-4 border-b border-line px-6 py-5">
                    <div>
                        <h2 class="font-display text-lg font-semibold text-ink" x-text="formMode === 'edit' ? 'Edit Petugas' : 'Tambah Petugas'"></h2>
                        <p class="mt-1 font-sans text-sm text-muted">Lengkapi data staf dan tentukan hak aksesnya.</p>
                    </div>
                    <button type="button" x-on:click="$dispatch('close-modal', 'officer-form')" class="rounded-lg p-1.5 text-muted transition hover:bg-canvas hover:text-ink" aria-label="Tutup modal">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form x-on:submit.prevent="submitForm(); $dispatch('close-modal', 'officer-form')" class="px-6 py-5">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-input name="name" label="Nama lengkap" x-model="form.name" placeholder="Nama staf" required />
                        <x-input name="nik" label="NIK (opsional)" x-model="form.nik" maxlength="16" placeholder="16 digit angka" mono />
                        <x-input name="email" type="email" label="Email" x-model="form.email" placeholder="nama@gadai-in.id" required />
                        <x-input name="phone" type="tel" label="No. HP" x-model="form.phone" maxlength="14" placeholder="08xxxxxxxxxx" mono required />
                        <div class="sm:col-span-2">
                            <label for="officer_address" class="mb-1.5 block text-sm font-medium text-ink">Alamat</label>
                            <textarea
                                id="officer_address"
                                name="address"
                                rows="2"
                                x-model="form.address"
                                placeholder="Alamat kantor atau domisili petugas."
                                class="block w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 font-sans text-sm text-ink shadow-sm placeholder:text-muted/60 transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                            ></textarea>
                        </div>

                        <div>
                            <label for="officer_role" class="mb-1.5 block text-sm font-medium text-ink">Peran <span class="text-brand-orange">*</span></label>
                            <select
                                id="officer_role"
                                name="role"
                                x-model="form.role"
                                class="block w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 font-sans text-sm text-ink shadow-sm transition focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                            >
                                <option value="officer">Petugas</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>

                        <div>
                            <span class="mb-1.5 block text-sm font-medium text-ink">Status akun</span>
                            <label class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border border-line bg-surface px-4 py-2.5">
                                <span class="font-sans text-sm text-ink" x-text="form.is_active ? 'Aktif — dapat login' : 'Nonaktif — tidak dapat login'"></span>
                                <span class="relative inline-flex items-center">
                                    <input type="checkbox" x-model="form.is_active" class="peer sr-only">
                                    <span class="h-6 w-11 rounded-full bg-line transition peer-checked:bg-emerald-500"></span>
                                    <span class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow transition peer-checked:translate-x-5"></span>
                                </span>
                            </label>
                        </div>

                        <x-input
                            name="password"
                            type="password"
                            label="Password"
                            x-model="form.password"
                            placeholder="Minimal 8 karakter"
                            hint="Kosongkan saat edit jika tidak ingin mengubah password."
                            class="sm:col-span-2"
                        />
                    </div>

                    <div class="mt-6 flex flex-col-reverse gap-2 border-t border-line pt-5 sm:flex-row sm:justify-end">
                        <x-button variant="outline" type="button" x-on:click="$dispatch('close-modal', 'officer-form')">Batal</x-button>
                        <x-button variant="navy" type="submit" x-text="formMode === 'edit' ? 'Simpan Perubahan' : 'Simpan Petugas'"></x-button>
                    </div>
                </form>
            </div>
        </x-modal>
    </div>
@endsection
