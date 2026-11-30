@extends('layouts.customer')

@section('title', 'Profil Nasabah')
@section('breadcrumb', 'Portal Nasabah / Profil')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="font-sans text-xs font-semibold uppercase tracking-[0.16em] text-brand-orange">Pengaturan akun</p>
                <h1 class="mt-2 font-display text-2xl font-bold tracking-tight text-ink sm:text-3xl">Profil Nasabah</h1>
                <p class="mt-2 max-w-2xl font-sans text-sm leading-relaxed text-muted">
                    Perbarui data diri dan keamanan akun Anda. Perubahan data diri akan diverifikasi petugas bila diperlukan.
                </p>
            </div>
            <x-badge color="emerald" label="Akun terverifikasi" class="self-start sm:self-auto" />
        </div>

        <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_360px] lg:items-start">
            <div class="space-y-6">
                <x-card padding="lg" x-data="{ saved: false }">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-4">
                            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-brand-navy font-display text-xl font-bold text-brand-yellow">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </span>
                            <div>
                                <h2 class="font-display text-lg font-semibold text-ink">Data diri</h2>
                                <p class="mt-0.5 font-sans text-sm text-muted">Data ini dipakai pada setiap pengajuan gadai.</p>
                            </div>
                        </div>
                        <x-badge color="neutral" label="Nasabah" />
                    </div>

                    <div x-show="saved" x-cloak x-transition class="mt-5 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <p class="font-sans text-sm font-medium text-emerald-800">Perubahan data diri berhasil disimpan.</p>
                    </div>

                    <form class="mt-6 space-y-5" x-on:submit.prevent="saved = true; window.scrollTo({ top: 0, behavior: 'smooth' })">
                        @csrf
                        @method('patch')

                        <div class="grid gap-5 sm:grid-cols-2">
                            <x-input
                                name="name"
                                label="Nama lengkap"
                                :value="$user->name"
                                autocomplete="name"
                                required
                            />

                            <x-input
                                name="nik"
                                label="NIK"
                                :value="$user->nik"
                                hint="NIK tidak dapat diubah. Hubungi petugas jika terdapat kekeliruan."
                                readonly
                                mono
                            />
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <x-input
                                name="email"
                                label="Email"
                                type="email"
                                :value="$user->email"
                                autocomplete="email"
                                required
                            />

                            <x-input
                                name="phone"
                                label="No. HP"
                                type="tel"
                                :value="$user->phone"
                                hint="Diawali 08, 10–14 digit."
                                autocomplete="tel"
                                mono
                                required
                            />
                        </div>

                        <div>
                            <div class="mb-1.5 flex items-center justify-between gap-3">
                                <label for="address" class="font-sans text-sm font-medium text-ink">
                                    Alamat <span class="text-brand-orange">*</span>
                                </label>
                                <span class="font-sans text-xs text-muted">Alamat domisili saat ini</span>
                            </div>
                            <textarea
                                id="address"
                                name="address"
                                rows="3"
                                required
                                placeholder="Nama jalan, nomor rumah, kelurahan, kota"
                                class="block w-full rounded-xl border border-line bg-surface px-3.5 py-3 font-sans text-sm text-ink shadow-sm transition placeholder:text-muted/60 focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                            >{{ old('address', $user->address) }}</textarea>
                        </div>

                        <div class="flex flex-col-reverse gap-3 border-t border-line pt-5 sm:flex-row sm:items-center sm:justify-end">
                            <x-button variant="outline" :href="url('/dashboard')">Batal</x-button>
                            <x-button variant="primary" type="submit">Simpan Perubahan</x-button>
                        </div>
                    </form>
                </x-card>

                <x-card padding="lg" x-data="{ passwordSaved: false }">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h2 class="font-display text-lg font-semibold text-ink">Ubah password</h2>
                            <p class="mt-1 font-sans text-sm text-muted">Gunakan password yang kuat dan tidak dipakai di layanan lain.</p>
                        </div>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-navy/5 text-brand-navy">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <rect x="4" y="10" width="16" height="11" rx="2" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 118 0v3M12 14v3" />
                            </svg>
                        </span>
                    </div>

                    <div x-show="passwordSaved" x-cloak x-transition class="mt-5 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <p class="font-sans text-sm font-medium text-emerald-800">Password berhasil diperbarui.</p>
                    </div>

                    <form class="mt-6 space-y-5" x-on:submit.prevent="passwordSaved = true">
                        @csrf
                        @method('put')

                        <x-input
                            name="current_password"
                            label="Password saat ini"
                            type="password"
                            autocomplete="current-password"
                            required
                        />

                        <div class="grid gap-5 sm:grid-cols-2">
                            <x-input
                                name="password"
                                label="Password baru"
                                type="password"
                                autocomplete="new-password"
                                required
                            />
                            <x-input
                                name="password_confirmation"
                                label="Konfirmasi password baru"
                                type="password"
                                autocomplete="new-password"
                                required
                            />
                        </div>

                        <div class="flex flex-col gap-2 rounded-xl border border-line bg-canvas p-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex flex-wrap gap-x-4 gap-y-1.5">
                                @foreach (['Minimal 8 karakter', 'Kombinasi huruf & angka', 'Tidak sama dengan NIK'] as $rule)
                                    <span class="inline-flex items-center gap-1.5 font-sans text-xs text-muted">
                                        <svg class="h-3.5 w-3.5 text-brand-orange" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                        {{ $rule }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex flex-col-reverse gap-3 border-t border-line pt-5 sm:flex-row sm:items-center sm:justify-end">
                            <x-button variant="outline" type="reset">Atur Ulang</x-button>
                            <x-button variant="navy" type="submit">Perbarui Password</x-button>
                        </div>
                    </form>
                </x-card>
            </div>

            <aside class="space-y-6 lg:sticky lg:top-24">
                <div class="overflow-hidden rounded-2xl bg-brand-navy text-white shadow-sidebar">
                    <div class="relative p-6">
                        <div class="pointer-events-none absolute -right-10 -top-14 h-32 w-32 rounded-full bg-brand-yellow/15 blur-2xl"></div>
                        <p class="relative font-sans text-xs font-semibold uppercase tracking-[0.16em] text-white/55">Ringkasan akun</p>
                        <p class="relative mt-3 font-display text-xl font-semibold text-white">{{ $user->name }}</p>
                        <p class="relative mt-1 font-mono text-xs tabular-nums text-white/60">{{ $user->email }}</p>

                        <div class="relative mt-5 space-y-3 border-t border-white/10 pt-4">
                            <div class="flex items-center justify-between gap-3">
                                <span class="font-sans text-xs text-white/60">NIK</span>
                                <span class="font-mono text-xs font-medium tabular-nums text-white">{{ $user->nik }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <span class="font-sans text-xs text-white/60">No. HP</span>
                                <span class="font-mono text-xs font-medium tabular-nums text-white">{{ $user->phone }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <span class="font-sans text-xs text-white/60">Status akun</span>
                                <x-badge color="yellow" label="Aktif" />
                            </div>
                        </div>
                    </div>
                    <div class="border-t border-white/10 bg-white/5 px-6 py-3">
                        <p class="font-sans text-[11px] leading-relaxed text-white/50">Perubahan data penting dapat memerlukan verifikasi petugas.</p>
                    </div>
                </div>

                <x-card>
                    <div class="flex items-start gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-orange/10 text-brand-orange">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 3v5c0 4.5-3 8.5-7 10-4-1.5-7-5.5-7-10V6l7-3z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 12l1.8 1.8 3.7-3.8" />
                            </svg>
                        </span>
                        <div>
                            <h2 class="font-display text-sm font-semibold text-brand-navy">Kenapa data harus benar?</h2>
                            <p class="mt-1.5 font-sans text-xs leading-relaxed text-muted">
                                Nama, NIK, dan No. HP harus sesuai identitas. Data yang tidak cocok dapat menghambat pencairan pinjaman.
                            </p>
                        </div>
                    </div>
                </x-card>

                <x-card>
                    <h2 class="font-display text-sm font-semibold text-ink">Butuh bantuan?</h2>
                    <p class="mt-1.5 font-sans text-xs leading-relaxed text-muted">Hubungi petugas kami untuk perubahan NIK atau kendala akun.</p>
                    <a href="mailto:cs@gadai-in.example" class="mt-3 inline-flex items-center gap-1.5 font-sans text-xs font-semibold text-brand-orange transition hover:text-brand-orange-hover">
                        cs@gadai-in.example
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </x-card>
            </aside>
        </div>
    </div>
@endsection
