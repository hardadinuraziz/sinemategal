@extends('layouts.app')

@section('title', 'Mode Presentasi - Sinema Tegal')
@section('body_class', 'presentation-page')
@section('hide_app_chrome', '1')

@section('content')
<div class="presentation-deck" id="presentationDeck">
    <!-- Top Presenter Bar -->
    <header class="presentation-topbar">
        <div class="presentation-topbar-left">
            <a href="{{ route('home') }}" class="btn btn-secondary btn-sm">
                <x-icon name="arrow-left" :size="15" />
                <span>Kembali ke Web</span>
            </a>
            <span class="presentation-badge">MODE PRESENTASI</span>
        </div>

        <nav class="presentation-dots" aria-label="Navigasi slide">
            @foreach(['Pembuka', 'Solusi', 'Fitur', 'Arsitektur', 'Bisnis', 'Skenario & Akun', 'Live Demo'] as $idx => $label)
                <button type="button" class="presentation-dot {{ $idx === 0 ? 'is-active' : '' }}" data-slide-jump="{{ $idx }}" title="Slide {{ $idx + 1 }}: {{ $label }}">
                    <span class="presentation-dot-num">{{ $idx + 1 }}</span>
                    <span class="presentation-dot-label">{{ $label }}</span>
                </button>
            @endforeach
        </nav>

        <div class="presentation-topbar-right">
            <span id="slideCounter" class="presentation-counter tabular-nums">1 / 7</span>
            <button type="button" id="prevSlideBtn" class="btn btn-secondary btn-sm" aria-label="Slide sebelumnya">←</button>
            <button type="button" id="nextSlideBtn" class="btn btn-primary btn-sm" aria-label="Slide berikutnya">→</button>
            <button type="button" id="fullscreenSlideBtn" class="btn btn-secondary btn-sm" title="Layar Penuh (F)">⛶ Fullscreen</button>
        </div>
    </header>

    <!-- Slide Stage -->
    <div class="presentation-stage">
        <!-- Slide 1: Cover & Visi -->
        <section class="presentation-slide is-active" data-slide="0">
            <div class="presentation-hero-split">
                <div>
                    <span class="badge badge-vip" style="margin-bottom: 1rem;">PLATFORM BUDAYA DIGITAL TEGAL &amp; PANTURA</span>
                    <h1 class="presentation-h1">Sinema Tegal <span>(Laka-Laka)</span></h1>
                    <p class="presentation-lead">
                        Platform streaming hibrida untuk film bioskop rakyat (Pay-Per-View), dokumenter budaya pesisir, serta pemutar musik daerah &amp; populer berbasis Laravel.
                    </p>
                    <div class="presentation-stat-row">
                        <div class="presentation-stat">
                            <strong class="tabular-nums">{{ $stats['movies'] }}</strong>
                            <span>Film &amp; Dokumenter</span>
                        </div>
                        <div class="presentation-stat">
                            <strong class="tabular-nums">{{ $stats['tracks'] }}</strong>
                            <span>Koleksi Lagu</span>
                        </div>
                        <div class="presentation-stat">
                            <strong class="tabular-nums">{{ $stats['playlists'] }}</strong>
                            <span>Album / Playlist</span>
                        </div>
                        <div class="presentation-stat">
                            <strong class="tabular-nums">{{ $stats['categories'] }}</strong>
                            <span>Kategori Budaya</span>
                        </div>
                    </div>
                </div>
                <div class="presentation-logo-card">
                    <img src="/images/logo.svg" alt="Sinema Tegal" style="width: 100%; max-width: 380px; height: auto;">
                    <p class="presentation-tagline">"Ora Lagu Jowo Yo Ora Kepenak"</p>
                </div>
            </div>
        </section>

        <!-- Slide 2: Latar Belakang & Solusi -->
        <section class="presentation-slide" data-slide="1">
            <div class="presentation-slide-header">
                <span class="presentation-eyebrow">02 • LATAR BELAKANG &amp; SOLUSI</span>
                <h2>Mengangkat Karya Lokal ke Era Streaming Modern</h2>
            </div>
            <div class="presentation-grid-2">
                <div class="presentation-card">
                    <h3>Tantangan Saat Ini</h3>
                    <ul class="presentation-list">
                        <li>Karya film lokal, tari tradisi (Sintren), dan wayang cepak sulit menjangkau audiens muda secara digital.</li>
                        <li>Kreator daerah belum memiliki wadah terpadu untuk distribusi berbayar (tiket &amp; langganan) maupun katalog musik.</li>
                        <li>Pengalaman menikmati audio daerah sering terputus saat berpindah halaman.</li>
                    </ul>
                </div>
                <div class="presentation-card is-highlight">
                    <h3>Solusi Sinema Tegal</h3>
                    <ul class="presentation-list">
                        <li><strong>Bioskop Rakyat Digital:</strong> Sistem tiket premiere 7 hari dengan kode unik untuk mendukung sineas lokal.</li>
                        <li><strong>Pemutar Audio Persisten:</strong> Musik tetap berputar lintas halaman lengkap dengan lirik tersinkron (LRC).</li>
                        <li><strong>Dompet Bahari &amp; VIP Sebayu:</strong> Checkout 1-klik + integrasi simulasi pembayaran QRIS / Virtual Account.</li>
                        <li><strong>Kurator &amp; Admin Hub:</strong> Dashboard analitik &amp; manajemen konten berbasis RBAC.</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Slide 3: Fitur Utama -->
        <section class="presentation-slide" data-slide="2">
            <div class="presentation-slide-header">
                <span class="presentation-eyebrow">03 • FITUR UNGGULAN</span>
                <h2>Ekosistem Lengkap Film, Musik, &amp; Kurasi</h2>
            </div>
            <div class="presentation-grid-3">
                <div class="presentation-card">
                    <div class="presentation-icon"><x-icon name="film" :size="24" /></div>
                    <h3>Sinema &amp; Intro Trailer</h3>
                    <p>Intro trailer layar penuh interaktif, pratinjau cuplikan film, filter kategori, dan halaman pemutar khusus.</p>
                    <a href="{{ route('movies.index') }}" class="presentation-link" target="_blank" rel="noopener">Buka Katalog Film →</a>
                </div>
                <div class="presentation-card">
                    <div class="presentation-icon"><x-icon name="music" :size="24" /></div>
                    <h3>Nada Tegalan &amp; Album</h3>
                    <p>{{ $playlists->count() }} album pilihan (<em>Tembang Dolanan</em>, <em>Musik Jawa</em>, <em>Lagu Populer</em>, <em>Cover Ajeng Febria</em>, <em>Lagu Jawa Populer</em>) + player fullscreen &amp; lirik otomatis.</p>
                    <a href="{{ route('music.index') }}" class="presentation-link" target="_blank" rel="noopener">Buka Katalog Musik →</a>
                </div>
                <div class="presentation-card">
                    <div class="presentation-icon"><x-icon name="ticket" :size="24" /></div>
                    <h3>Tiket, VIP, &amp; Dompet</h3>
                    <p>Tiket Bioskop Rakyat, paket VIP Sebayu, saldo Dompet Bahari, serta checkout Midtrans/Sandbox multi-metode.</p>
                    <a href="{{ route('subscriptions.index') }}" class="presentation-link" target="_blank" rel="noopener">Lihat Paket VIP →</a>
                </div>
                <div class="presentation-card">
                    <div class="presentation-icon"><x-icon name="shield-lock" :size="24" /></div>
                    <h3>Kurator &amp; Admin Hub</h3>
                    <p>Statistik pendapatan, unggah film &amp; poster, auto-fetch lirik lagu, kelola status VIP, saldo, dan role pengguna.</p>
                    <a href="{{ route('admin.dashboard') }}" class="presentation-link" target="_blank" rel="noopener">Buka Admin Hub →</a>
                </div>
                <div class="presentation-card">
                    <div class="presentation-icon"><x-icon name="palette" :size="24" /></div>
                    <h3>Multi-Skin Winamp</h3>
                    <p>Personalisasi tema instan: Frutiger Aero, Winamp Classic, Bento Modern, Cyber Synthwave, Cinema Film, Silver Blue, &amp; Hantu Indonesia.</p>
                </div>
                <div class="presentation-card">
                    <div class="presentation-icon"><x-icon name="scroll-text" :size="24" /></div>
                    <h3>Lirik Real-Time (LRC)</h3>
                    <p>Sorotan lirik baris-per-baris yang mengikuti durasi audio, auto-scroll, dan tap lirik untuk melompat ke detik lagu.</p>
                </div>
            </div>
        </section>

        <!-- Slide 4: Arsitektur & Teknologi -->
        <section class="presentation-slide" data-slide="3">
            <div class="presentation-slide-header">
                <span class="presentation-eyebrow">04 • ARSITEKTUR &amp; TEKNOLOGI</span>
                <h2>Dibangun untuk Keandalan Lokal, Serverless, &amp; VPS</h2>
            </div>
            <div class="presentation-grid-2">
                <div class="presentation-card">
                    <h3>Stack Utama</h3>
                    <ul class="presentation-list">
                        <li><strong>Backend:</strong> Laravel 13 (PHP 8.4 / 8.5), Form Requests, Middleware RBAC (<code>EnsureAdmin</code>), Rate Limiter login.</li>
                        <li><strong>Database:</strong> SQLite + Self-healing <code>ensureDatabaseReady()</code> dengan fallback otomatis ke direktori temp.</li>
                        <li><strong>Frontend:</strong> Blade Components, Custom CSS responsif (Desktop &amp; Android), Vanilla JS Audio Engine + YouTube IFrame API.</li>
                        <li><strong>Integrasi:</strong> Midtrans Snap &amp; verifikasi webhook SHA-512, serta LRCLIB API untuk lirik tersinkron.</li>
                    </ul>
                </div>
                <div class="presentation-card">
                    <h3>Infrastruktur &amp; Quality Assurance</h3>
                    <ul class="presentation-list">
                        <li><strong>Cloud Serverless:</strong> Vercel (<code>sinemategal-steel.vercel.app</code>) tersinkron otomatis lewat GitHub <code>main</code>.</li>
                        <li><strong>VPS Production:</strong> Ubuntu 24.04 LTS + Nginx + PHP 8.4-FPM (<code>/var/www/sinemategal</code>).</li>
                        <li><strong>Pengujian Otomatis:</strong> 25 Feature &amp; Unit tests PHPUnit (RBAC admin, payment webhook idempoten, playback album, lirik).</li>
                        <li><strong>Formatting:</strong> Laravel Pint terverifikasi bersih.</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Slide 5: Model Bisnis & Alur Transaksi -->
        <section class="presentation-slide" data-slide="4">
            <div class="presentation-slide-header">
                <span class="presentation-eyebrow">05 • MODEL BISNIS &amp; MONETISASI</span>
                <h2>3 Jalur Pendapatan Terintegrasi</h2>
            </div>
            <div class="presentation-grid-3">
                <div class="presentation-card">
                    <span class="badge badge-ticket" style="margin-bottom: 0.75rem;">1. PAY-PER-VIEW</span>
                    <h3>Tiket Premiere</h3>
                    <p>Penonton membeli tiket satuan untuk film unggulan (aktif 7 hari dengan kode tiket unik <code>TGL-...</code>).</p>
                </div>
                <div class="presentation-card">
                    <span class="badge badge-vip" style="margin-bottom: 0.75rem;">2. LANGGANAN VIP</span>
                    <h3>VIP Sebayu</h3>
                    <p>Paket berjangka (<em>Paket Cilik</em>, <em>Paket Wasgitel</em>, <em>Paket Laka-Laka</em>) untuk membuka seluruh katalog arsip &amp; sinema VIP.</p>
                </div>
                <div class="presentation-card">
                    <span class="badge badge-free" style="margin-bottom: 0.75rem;">3. DOMPET DIGITAL</span>
                    <h3>Dompet Bahari</h3>
                    <p>Top-up saldo dan transaksi 1-klik via QRIS, Virtual Account, atau Bank Transfer dengan status real-time.</p>
                </div>
            </div>
        </section>

        <!-- Slide 6: Skenario Demo & Akun Uji Coba -->
        <section class="presentation-slide" data-slide="5">
            <div class="presentation-slide-header">
                <span class="presentation-eyebrow">06 • SKENARIO DEMO PRESENTASI</span>
                <h2>Urutan Demo &amp; Akun Siap Pakai</h2>
            </div>
            <div class="presentation-grid-2">
                <div class="presentation-card">
                    <h3>Alur Demo 5 Menit</h3>
                    <ol class="presentation-ordered">
                        <li><strong>Beranda (<a href="{{ route('home') }}" target="_blank" rel="noopener">/</a>):</strong> Tampilkan intro trailer layar penuh lalu klik <em>Lewati Intro</em> untuk melihat katalog unggulan.</li>
                        <li><strong>Sinema (<a href="{{ route('movies.index') }}" target="_blank" rel="noopener">/movies</a>):</strong> Buka detail film tiket (<em>Sintren</em>), demonstrasikan beli tiket hingga menonton.</li>
                        <li><strong>Musik (<a href="{{ route('music.index') }}" target="_blank" rel="noopener">/music</a>):</strong> Putar album <em>Lagu Jawa Populer</em> / <em>Cover Ajeng Febria</em> / <em>Musik Jawa</em>, buka pemutar penuh &amp; lirik.</li>
                        <li><strong>Dompet &amp; VIP (<a href="{{ route('wallet.index') }}" target="_blank" rel="noopener">/wallet</a>):</strong> Tunjukkan saldo Dompet Bahari &amp; simulasi pembayaran paket VIP.</li>
                        <li><strong>Admin Hub (<a href="{{ route('admin.dashboard') }}" target="_blank" rel="noopener">/admin</a>):</strong> Login sebagai admin untuk melihat statistik, tambah film/lagu, dan kelola pengguna.</li>
                    </ol>
                </div>
                <div class="presentation-card">
                    <h3>Daftar Akun Demo (Password: <code>password</code>)</h3>
                    <div class="presentation-accounts">
                        @foreach([
                            ['role' => 'Admin / Kurator', 'email' => 'admin@sinemategal.id', 'desc' => 'Akses penuh Kurator Hub & semua konten'],
                            ['role' => 'Anggota VIP', 'email' => 'vip@sinemategal.id', 'desc' => 'VIP Wasgitel aktif untuk film & musik VIP'],
                            ['role' => 'User Reguler', 'email' => 'user@sinemategal.id', 'desc' => 'Memiliki 1 tiket film Sintren aktif'],
                            ['role' => 'Kreator Lokal', 'email' => 'creator@sinemategal.id', 'desc' => 'Profil sineas & musisi Tegal'],
                        ] as $acc)
                            <div class="presentation-account-row">
                                <div>
                                    <strong>{{ $acc['role'] }}</strong>
                                    <div class="presentation-account-email">{{ $acc['email'] }}</div>
                                    <small>{{ $acc['desc'] }}</small>
                                </div>
                                <button type="button" class="btn btn-secondary btn-sm" data-copy-email="{{ $acc['email'] }}">Salin</button>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- Slide 7: Live Demo & Penutup -->
        <section class="presentation-slide" data-slide="6">
            <div class="presentation-closing">
                <img src="/images/logo.svg" alt="Sinema Tegal" style="height: 82px; width: auto; margin-bottom: 1rem;">
                <h2>Matur Suwun • Tegal Laka-Laka</h2>
                <p class="presentation-lead" style="max-width: 680px; margin: 0.75rem auto 1.75rem;">
                    Website siap didemonstrasikan secara langsung baik melalui laptop maupun HP Android via URL publik Vercel.
                </p>
                <div class="presentation-link-pill">
                    <span>Link Presentasi Publik:</span>
                    <strong>https://sinemategal-steel.vercel.app</strong>
                </div>
                <div class="presentation-actions">
                    <a href="{{ route('home') }}" class="btn btn-primary btn-lg">Mulai Demo di Beranda →</a>
                    <a href="{{ route('login') }}" class="btn btn-secondary btn-lg">Halaman Login</a>
                    <a href="{{ route('music.index') }}" class="btn btn-secondary btn-lg">Katalog Musik</a>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-lg">Panel Admin</a>
                </div>
            </div>
        </section>
    </div>
</div>

<script>
(() => {
    const slides = Array.from(document.querySelectorAll('.presentation-slide'));
    const dots = Array.from(document.querySelectorAll('[data-slide-jump]'));
    const counter = document.getElementById('slideCounter');
    const prevBtn = document.getElementById('prevSlideBtn');
    const nextBtn = document.getElementById('nextSlideBtn');
    const fsBtn = document.getElementById('fullscreenSlideBtn');
    const deck = document.getElementById('presentationDeck');
    let current = 0;

    function goTo(index) {
        current = Math.max(0, Math.min(slides.length - 1, index));
        slides.forEach((s, i) => s.classList.toggle('is-active', i === current));
        dots.forEach((d, i) => d.classList.toggle('is-active', i === current));
        if (counter) counter.textContent = `${current + 1} / ${slides.length}`;
        if (prevBtn) prevBtn.disabled = current === 0;
        if (nextBtn) nextBtn.disabled = current === slides.length - 1;
    }

    prevBtn?.addEventListener('click', () => goTo(current - 1));
    nextBtn?.addEventListener('click', () => goTo(current + 1));
    dots.forEach((dot) => {
        dot.addEventListener('click', () => goTo(Number(dot.dataset.slideJump)));
    });

    function toggleFullscreen() {
        if (!document.fullscreenElement) {
            (deck || document.documentElement).requestFullscreen?.().catch(() => {});
        } else {
            document.exitFullscreen?.().catch(() => {});
        }
    }

    fsBtn?.addEventListener('click', toggleFullscreen);

    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight' || e.key === 'PageDown' || e.key === ' ') {
            if (e.target.tagName !== 'BUTTON' && e.target.tagName !== 'A') {
                e.preventDefault();
            }
            goTo(current + 1);
        } else if (e.key === 'ArrowLeft' || e.key === 'PageUp') {
            goTo(current - 1);
        } else if (e.key === 'f' || e.key === 'F') {
            toggleFullscreen();
        }
    });

    document.querySelectorAll('[data-copy-email]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const email = btn.dataset.copyEmail;
            try {
                await navigator.clipboard.writeText(email);
                const prev = btn.textContent;
                btn.textContent = 'Tersalin ✓';
                setTimeout(() => { btn.textContent = prev; }, 1400);
            } catch {}
        });
    });

    goTo(0);
})();
</script>
@endsection
