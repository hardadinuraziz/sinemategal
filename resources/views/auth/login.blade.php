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
                <div style="margin-bottom: 1.75rem;">
                    <h1 style="font-size: 1.75rem; color: var(--text-main); font-weight: 800; margin-bottom: 0.35rem;">
                        Mlebu Akun Sinema Tegal
                    </h1>
                    <p style="color: var(--text-muted); font-size: 0.88rem;">
                        Nonton film lokal sarta ngrungokna nada Tegalan laka-laka.
                    </p>
                </div>

                @if($errors->any())
                    <div class="flash-message flash-error" style="margin-bottom: 1.25rem;">
                        <span>⚠️</span>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Alamat Email:</label>
                        <input type="email" name="email" value="{{ old('email', 'vip@sinemategal.id') }}" class="form-control" placeholder="jeneng@domain.com" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Kata Sandi (Password):</label>
                        <input type="password" name="password" value="password" class="form-control" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.85rem; font-size: 1rem; margin-top: 0.5rem;">
                        Mlebu Saiki
                    </button>
                </form>

                <div style="text-align: center; margin-top: 1.5rem; font-size: 0.85rem; color: var(--text-muted);">
                    Durung duwe akun?
                    <a href="{{ route('register') }}" style="color: var(--gold-400); font-weight: 700;">Daftar Akun Anyar</a>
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
