@extends('layouts.app')

@section('title', 'Mlebu Akun - Sinema Tegal')
@section('body_class', 'auth-landing-page')
@section('hide_app_chrome', '1')

@section('content')
<div class="container auth-split-container">
    <div class="auth-split-shell">
        <!-- Left: Login Form -->
        <div class="auth-split-left">
            <div class="auth-card">
                <a href="{{ route('home') }}" class="auth-back-link">
                    <x-icon name="arrow-left" :size="15" />
                    <span>Kembali ke Beranda</span>
                </a>

                <div style="margin-bottom: 1.75rem;">
                    <h1 style="font-size: 1.75rem; color: var(--text-main); font-weight: 800; margin-bottom: 0.35rem;">
                        Mlebu Akun Sinema Tegal
                    </h1>
                    <p style="color: var(--text-muted); font-size: 0.88rem;">
                        Nonton film lokal sarta ngrungokna nada Tegalan laka-laka.
                    </p>
                </div>

                @if($errors->any())
                    <div class="flash-message flash-error" role="alert" style="margin-bottom: 1.25rem;">
                        <x-icon name="alert-triangle" :size="17" />
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="form-group">
                        <label for="loginEmail" class="form-label">Alamat Email</label>
                        <input id="loginEmail" type="email" name="email" value="{{ old('email', 'user@sinemategal.id') }}" autocomplete="email" class="form-control" placeholder="nama@email.com" required autofocus>
                    </div>

                    <div class="form-group">
                        <label for="loginPassword" class="form-label">Kata Sandi</label>
                        <div class="password-field-wrap">
                            <input id="loginPassword" type="password" name="password" value="password" autocomplete="current-password" class="form-control" placeholder="Masukkan kata sandi" required>
                            <button type="button" class="password-toggle-btn" data-password-toggle="loginPassword" aria-label="Tampilkan kata sandi" aria-pressed="false">
                                <span class="icon-show"><x-icon name="eye" :size="17" /></span>
                                <span class="icon-hide" hidden><x-icon name="eye-off" :size="17" /></span>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" data-loading-text="Memproses masuk..." style="width: 100%; padding: 0.85rem; font-size: 0.98rem; margin-top: 0.5rem;">
                        Mlebu Saiki
                    </button>
                </form>

                <div style="text-align: center; margin-top: 1.75rem; padding-top: 1.25rem; border-top: 1px solid var(--border-subtle); font-size: 0.85rem; color: var(--text-muted);">
                    Durung duwe akun?
                    <a href="{{ route('register') }}" style="color: var(--gold-500); font-weight: 700;">Daftar Akun Anyar</a>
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
