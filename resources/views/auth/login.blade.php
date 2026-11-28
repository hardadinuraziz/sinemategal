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
                <input id="loginEmail" type="email" name="email" value="{{ old('email', 'vip@sinemategal.id') }}" autocomplete="email" class="form-control" placeholder="jeneng@domain.com" required>
            </div>

            <div class="form-group">
                <label for="loginPassword" class="form-label">Kata Sandi</label>
                <input id="loginPassword" type="password" name="password" value="password" autocomplete="current-password" class="form-control" placeholder="Masukkan kata sandi" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.85rem; font-size: 0.98rem; margin-top: 0.5rem;">
                Mlebu Saiki
            </button>
        </form>

        <!-- Quick 1-Click Demo Profiles -->
        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border-subtle);">
            <div style="font-size: 0.8rem; color: var(--gold-500); font-weight: 700; margin-bottom: 0.7rem; display: flex; align-items: center; justify-content: center; gap: 0.4rem;">
                <x-icon name="key" :size="14" />
                <span>Uji Akun Demo (Masuk 1-Klik)</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                @php
                    $demoUsers = \App\Models\User::take(4)->get();
                @endphp
                @foreach($demoUsers as $du)
                    <a href="{{ route('demo.switch', $du->id) }}" class="btn btn-secondary btn-sm" style="justify-content: flex-start; text-align: left; padding: 0.55rem 0.8rem;">
                        <x-icon name="user" :size="16" />
                        <div style="flex-grow: 1; min-width: 0;">
                            <div style="font-weight: 700; color: var(--text-main); font-size: 0.82rem;">{{ $du->name }}</div>
                            <div style="font-size: 0.72rem; color: var(--text-muted);">
                                {{ $du->email }} &bull; {{ $du->role }} @if($du->hasVipAccess()) (VIP Aktif) @endif
                            </div>
                        </div>
                        <span style="color: var(--gold-500); font-size: 0.75rem; display: inline-flex; align-items: center; gap: 0.25rem;">
                            <span>Mlebu</span>
                            <x-icon name="arrow-right" :size="13" />
                        </span>
                    </a>
                @endforeach
            </div>
        </div>

        <div style="text-align: center; margin-top: 1.5rem; font-size: 0.85rem; color: var(--text-muted);">
            Durung duwe akun? 
            <a href="{{ route('register') }}" style="color: var(--gold-500); font-weight: 700;">Daftar Akun Anyar</a>
        </div>
    </div>
</div>
@endsection
