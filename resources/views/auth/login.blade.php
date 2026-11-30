@extends('layouts.auth')

@section('title', 'Masuk — Gadai-In')

@section('content')
    <div class="flex items-center justify-between gap-3">
        <x-badge color="navy" label="Portal Nasabah" />
        <a href="{{ url('/') }}" class="font-sans text-xs font-semibold text-muted transition hover:text-brand-navy">
            Kembali ke beranda
        </a>
    </div>

    <h1 class="mt-5 font-display text-2xl font-bold tracking-tight text-ink">Masuk ke akun Anda</h1>
    <p class="mt-2 font-sans text-sm leading-relaxed text-muted">
        Lanjutkan pengajuan gadai dan pantau pinjaman Anda dari satu tempat.
    </p>

    <x-auth-session-status class="mt-4" :status="session('status')" />

    @if ($errors->any())
        <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3">
            <p class="font-sans text-sm font-semibold text-red-700">Email atau password salah.</p>
            <p class="mt-1 font-sans text-xs text-red-600">Periksa kembali data yang Anda masukkan.</p>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
        @csrf

        <x-input
            name="email"
            label="Email"
            type="email"
            placeholder="nama@email.com"
            autocomplete="username"
            required
            autofocus
        />

        <div>
            <div class="mb-1.5 flex items-center justify-between gap-3">
                <label for="password" class="font-sans text-sm font-medium text-ink">
                    Password <span class="text-brand-orange">*</span>
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="font-sans text-xs font-semibold text-brand-orange transition hover:text-brand-orange-hover">
                        Lupa password?
                    </a>
                @endif
            </div>
            <x-input
                name="password"
                type="password"
                placeholder="Masukkan password"
                autocomplete="current-password"
                required
            />
        </div>

        <label for="remember_me" class="inline-flex items-center gap-2.5">
            <input
                id="remember_me"
                name="remember"
                type="checkbox"
                class="h-4 w-4 rounded border-line text-brand-orange shadow-sm focus:ring-brand-orange/30"
            >
            <span class="font-sans text-sm text-muted">Ingat saya di perangkat ini</span>
        </label>

        <x-button type="submit" variant="primary" size="lg" class="w-full">
            Masuk
        </x-button>
    </form>

    <div class="mt-6 border-t border-line pt-5">
        <p class="text-center font-sans text-sm text-muted">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold text-brand-orange transition hover:text-brand-orange-hover">Daftar gratis</a>
        </p>
    </div>
@endsection
