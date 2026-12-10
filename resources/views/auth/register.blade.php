@extends('layouts.app')

@section('title', 'Daftar Akun Anyar - Sinema Tegal')
@section('body_class', 'auth-landing-page')
@section('hide_app_chrome', '1')

@section('content')
<div class="container auth-split-container">
    <div class="auth-split-shell">
        <!-- Left: Register Form -->
        <div class="auth-split-left">
            <div class="auth-card">
                <a href="{{ route('home') }}" class="auth-back-link">
                    <x-icon name="arrow-left" :size="15" />
                    <span>Kembali ke Beranda</span>
                </a>

                <div style="margin-bottom: 1.5rem;">
                    <h1 style="font-size: 1.75rem; color: var(--text-main); font-weight: 800; margin-bottom: 0.35rem;">
                        Daftar Warga Sinema Tegal
                    </h1>
                    <p style="color: var(--text-muted); font-size: 0.88rem;">
                        Oleh bonus saldo Dompet Bahari <strong class="tabular-nums">Rp 100.000</strong> nggo nyoba tuku tiket premiere &amp; musik.
                    </p>
                </div>

                @if($errors->any())
                    <div class="flash-message flash-error" role="alert" style="margin-bottom: 1.25rem;">
                        <x-icon name="alert-triangle" :size="17" />
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="form-group">
                        <label for="regName" class="form-label">Jeneng Lengkap</label>
                        <input id="regName" type="text" name="name" value="{{ old('name') }}" autocomplete="name" class="form-control" placeholder="Contoh: Mas Bowo Kalisapu" required autofocus>
                    </div>

                    <div class="form-group">
                        <label for="regEmail" class="form-label">Alamat Email</label>
                        <input id="regEmail" type="email" name="email" value="{{ old('email') }}" autocomplete="email" class="form-control" placeholder="nama@email.com" required>
                    </div>

                    <div class="form-group">
                        <label for="regPassword" class="form-label">Kata Sandi (Minimal 6 karakter)</label>
                        <div class="password-field-wrap">
                            <input id="regPassword" type="password" name="password" autocomplete="new-password" minlength="6" class="form-control" placeholder="Minimal 6 karakter" required>
                            <button type="button" class="password-toggle-btn" data-password-toggle="regPassword" aria-label="Tampilkan kata sandi" aria-pressed="false">
                                <span class="icon-show"><x-icon name="eye" :size="17" /></span>
                                <span class="icon-hide" hidden><x-icon name="eye-off" :size="17" /></span>
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="regPasswordConfirm" class="form-label">Konfirmasi Kata Sandi</label>
                        <div class="password-field-wrap">
                            <input id="regPasswordConfirm" type="password" name="password_confirmation" autocomplete="new-password" minlength="6" class="form-control" placeholder="Ulangi kata sandi" required>
                            <button type="button" class="password-toggle-btn" data-password-toggle="regPasswordConfirm" aria-label="Tampilkan konfirmasi kata sandi" aria-pressed="false">
                                <span class="icon-show"><x-icon name="eye" :size="17" /></span>
                                <span class="icon-hide" hidden><x-icon name="eye-off" :size="17" /></span>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" data-loading-text="Mendaftarkan akun..." style="width: 100%; padding: 0.85rem; font-size: 0.98rem; margin-top: 0.5rem;">
                        <x-icon name="user-plus" :size="17" />
                        <span>Daftar &amp; Klaim Bonus Saldo</span>
                    </button>
                </form>

                <div style="text-align: center; margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1px solid var(--border-subtle); font-size: 0.85rem; color: var(--text-muted);">
                    Wis duwe akun?
                    <a href="{{ route('login') }}" style="color: var(--gold-500); font-weight: 700;">Mlebu ning kene</a>
                </div>
            </div>
        </div>

        <!-- Right: Original Website Logo + Tagline -->
        <div class="auth-split-right">
            <img src="/images/logo.svg" alt="Sinema Tegal" class="auth-showcase-logo">
            <p class="auth-showcase-tagline">Ora Lagu Jowo Yo Ora Kepenak</p>
        </div>
    </div>
</div>
@endsection
