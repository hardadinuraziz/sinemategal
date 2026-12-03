@extends('layouts.app')

@section('title', 'Mlebu Akun - Sinema Tegal')

@section('content')
<div class="container" style="padding-top: 3.5rem; max-width: 480px;">
    <div class="auth-card">
        <div style="text-align: center; margin-bottom: 2rem;">
            <img src="/images/logo.svg" alt="Sinema Tegal" style="height: 68px; width: auto; margin: 0 auto 0.75rem; display: block;">
            <h1 style="font-size: 1.8rem; color: var(--text-main); font-weight: 800; margin-bottom: 0.35rem;">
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
                <input id="loginEmail" type="email" name="email" value="{{ old('email') }}" autocomplete="email" class="form-control" placeholder="nama@email.com" required autofocus>
            </div>

            <div class="form-group">
                <label for="loginPassword" class="form-label">Kata Sandi</label>
                <input id="loginPassword" type="password" name="password" autocomplete="current-password" class="form-control" placeholder="Masukkan kata sandi" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.85rem; font-size: 0.98rem; margin-top: 0.5rem;">
                Mlebu Saiki
            </button>
        </form>

        <div style="text-align: center; margin-top: 1.75rem; padding-top: 1.25rem; border-top: 1px solid var(--border-subtle); font-size: 0.85rem; color: var(--text-muted);">
            Durung duwe akun?
            <a href="{{ route('register') }}" style="color: var(--gold-500); font-weight: 700;">Daftar Akun Anyar</a>
        </div>
    </div>
</div>
@endsection
