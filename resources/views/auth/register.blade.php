@extends('layouts.auth')

@section('title', 'Daftar Akun — Gadai-In')

@section('content')
    <div class="flex items-center justify-between gap-3">
        <x-badge color="navy" label="Registrasi Nasabah" />
        <a href="{{ url('/') }}" class="font-sans text-xs font-semibold text-muted transition hover:text-brand-navy">
            Kembali ke beranda
        </a>
    </div>

    <h1 class="mt-5 font-display text-2xl font-bold tracking-tight text-ink">Buat akun nasabah</h1>
    <p class="mt-2 font-sans text-sm leading-relaxed text-muted">
        Lengkapi data diri Anda untuk mulai mengajukan gadai secara online.
    </p>

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
        @csrf

        <x-input
            name="name"
            label="Nama lengkap"
            placeholder="Sesuai KTP"
            autocomplete="name"
            required
            autofocus
        />

        <x-input
            name="nik"
            label="NIK"
            placeholder="16 digit angka"
            inputmode="numeric"
            maxlength="16"
            pattern="[0-9]{16}"
            hint="NIK harus terdiri dari 16 digit angka."
            mono
            required
        />

        <x-input
            name="email"
            label="Email"
            type="email"
            placeholder="nama@email.com"
            autocomplete="username"
            required
        />

        <x-input
            name="phone"
            label="No. HP"
            type="tel"
            placeholder="08xxxxxxxxxx"
            inputmode="numeric"
            maxlength="14"
            autocomplete="tel"
            hint="Gunakan nomor aktif dengan awalan 08."
            mono
            required
        />

        <div>
            <label for="address" class="mb-1.5 block font-sans text-sm font-medium text-ink">
                Alamat <span class="text-brand-orange">*</span>
            </label>
            <textarea
                id="address"
                name="address"
                rows="3"
                placeholder="Alamat lengkap sesuai domisili"
                class="block w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 font-sans text-sm text-ink shadow-sm transition placeholder:text-muted/60 focus:border-brand-orange focus:outline-none focus:ring-2 focus:ring-brand-orange/20"
                required
            >{{ old('address') }}</textarea>
            @error('address')
                <p class="mt-1.5 font-sans text-xs font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <x-input
                name="password"
                label="Password"
                type="password"
                placeholder="Minimal 8 karakter"
                autocomplete="new-password"
                hint="Minimal 8 karakter."
                required
            />

            <x-input
                name="password_confirmation"
                label="Konfirmasi password"
                type="password"
                placeholder="Ulangi password"
                autocomplete="new-password"
                required
            />
        </div>

        <label for="terms" class="flex items-start gap-2.5 pt-1">
            <input
                id="terms"
                name="terms"
                type="checkbox"
                class="mt-0.5 h-4 w-4 rounded border-line text-brand-orange shadow-sm focus:ring-brand-orange/30"
                required
            >
            <span class="font-sans text-xs leading-relaxed text-muted">
                Saya menyetujui syarat dan ketentuan serta kebijakan privasi Gadai-In.
            </span>
        </label>

        <x-button type="submit" variant="primary" size="lg" class="w-full">
            Daftar Sekarang
        </x-button>
    </form>

    <div class="mt-6 border-t border-line pt-5">
        <p class="text-center font-sans text-sm text-muted">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-brand-orange transition hover:text-brand-orange-hover">Masuk di sini</a>
        </p>
    </div>
@endsection
