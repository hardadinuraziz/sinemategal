<!DOCTYPE html>
<html lang="id" data-skin="cinema-classic">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sinema Tegal') - Platform Streaming Film & Nada Khas Tegalan</title>
    <meta name="description" content="Platform streaming film lokal khas Tegal, dokumenter tradisi Sintren, komedi ngapak, wayang cepak Ki Enthus, dan tembang pantura legendaris.">
    
    <!-- Google Fonts: Editorial Display Serif + Clean UI Sans + Tabular Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Playfair+Display:ital,wght@0,500;0,600;0,700;0,800;1,400&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    
    <!-- Enforce unified Editorial Cinema theme (other skins disabled) -->
    <script>
        (function () {
            document.documentElement.dataset.skin = 'cinema-classic';
            try {
                localStorage.setItem('sinema_tegal_skin', 'cinema-classic');
            } catch (e) {}
        })();
    </script>
    @if(request()->routeIs('home'))
    <!-- Hide layout before first paint while the intro trailer is pending -->
    <script>
        (function () {
            try {
                var skipIntro = new URLSearchParams(window.location.search).get('skip_intro') === '1';
                if (!skipIntro) {
                    document.documentElement.classList.add('intro-pending');
                }
            } catch (e) {}
        })();
    </script>
    @endif

    <!-- Vanilla CSS Stylesheet (Root Relative to prevent HTTPS Mixed Content) -->
    <link rel="stylesheet" href="/css/app.css?v={{ filemtime(public_path('css/app.css')) }}">
    @yield('styles')
</head>
<body class="@yield('body_class')">
    <a href="#mainContent" class="skip-to-content">Lewati ke konten utama</a>
    <!-- Editorial Cinema Subtle Batik Backdrop -->
    <div class="frutiger-aero-scene" aria-hidden="true"></div>

    @unless(View::hasSection('hide_app_chrome'))
    <!-- Navigation Header (Minimalist Modern) -->
    <header class="site-navbar">
        <div class="container nav-container">
            <!-- Brand Logo (Winamp Style) -->
            <a href="{{ route('home') }}" class="nav-brand">
                <div class="brand-icon brand-icon-logo">
                    <img decoding="async" src="/images/logo-icon.svg" alt="Sinema Tegal" class="logo-sidebar-icon" style="height: 48px; width: 48px; object-fit: contain;">
                    <img decoding="async" src="/images/logo.svg" alt="Sinema Tegal" class="logo-mobile-full" style="height: 46px; width: auto; object-fit: contain;">
                </div>
                <span class="brand-badge">Platform Budaya</span>
            </a>

            <!-- Navigation Links -->
            <nav aria-label="Navigasi utama">
                <ul class="nav-links">
                    <li>
                        <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" aria-label="Beranda" title="Beranda">
                            <svg class="sidebar-nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1z"/></svg><span class="sidebar-nav-label">Beranda</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('movies.index') }}" class="nav-link {{ request()->routeIs('movies.*') ? 'active' : '' }}" aria-label="Sinema" title="Sinema">
                            <svg class="sidebar-nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 4v16M17 4v16M3 9h4m-4 6h4m10-6h4m-4 6h4"/></svg><span class="sidebar-nav-label">Sinema</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('music.index') }}" class="nav-link {{ request()->routeIs('music.*') ? 'active' : '' }}" aria-label="Musik" title="Musik">
                            <svg class="sidebar-nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg><span class="sidebar-nav-label">Musik</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('subscriptions.index') }}" class="nav-link {{ request()->routeIs('subscriptions.*') ? 'active' : '' }}" aria-label="VIP Sebayu" title="VIP Sebayu">
                            <svg class="sidebar-nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18h18"/><path d="M4 15 2 6l5 4 5-6 5 6 5-4-2 9Z"/></svg><span class="sidebar-nav-label">VIP</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('tickets.mine') }}" class="nav-link {{ request()->routeIs('tickets.*') ? 'active' : '' }}" aria-label="Tiket Saya" title="Tiket Saya">
                            <svg class="sidebar-nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2M13 17v2M13 11v2"/></svg><span class="sidebar-nav-label">Tiket</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('presentation') }}" class="nav-link {{ request()->routeIs('presentation') ? 'active' : '' }}" aria-label="Mode Presentasi" title="Mode Presentasi">
                            <svg class="sidebar-nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M12 16v4"/><path d="M8 20h8"/><path d="m9.5 8.5 5 2.5-5 2.5Z"/></svg><span class="sidebar-nav-label">Presentasi</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Actions / Auth -->
            <div class="nav-actions">
                @auth
                    <!-- Dompet Bahari Pill -->
                    <a href="{{ route('wallet.index') }}" class="user-wallet-badge" title="Saldo Dompet Bahari" aria-label="Saldo Dompet Bahari">
                        <svg class="sidebar-nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="15" rx="2"/><path d="M3 9h18M16 15h2"/><path d="M6 5V3h12v2"/></svg>
                        <span style="color: var(--text-muted); font-size: 0.75rem;">Saldo:</span>
                        <span class="tabular-nums">Rp {{ number_format(Auth::user()->wallet_balance, 0, ',', '.') }}</span>
                    </a>

                    <!-- User Profile Dropdown Pill -->
                    <div class="user-menu-pill">
                        <img decoding="async" src="{{ Auth::user()->avatar ?? 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100' }}" alt="Avatar {{ Auth::user()->name }}" class="user-avatar">
                        <span style="font-weight: 600; color: var(--text-main);">{{ Str::limit(Auth::user()->name, 14) }}</span>
                        @if(Auth::user()->hasVipAccess())
                            <span class="badge badge-vip" style="padding: 1px 5px; font-size: 0.6rem;">VIP</span>
                        @endif
                        <form action="{{ route('logout') }}" method="POST" style="margin-left: 0.25rem;">
                            @csrf
                            <button type="submit" class="btn btn-secondary btn-sm" style="padding: 0.15rem 0.45rem; font-size: 0.72rem;" title="Keluar" aria-label="Keluar">
                                <svg class="sidebar-nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M10 17l5-5-5-5M15 12H3"/><path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/></svg><span class="sidebar-nav-label">Keluar</span>
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-secondary btn-sm" aria-label="Masuk" title="Masuk"><svg class="sidebar-nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5m5 5H3"/></svg><span class="sidebar-nav-label">Masuk</span></a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm" aria-label="Daftar" title="Daftar"><svg class="sidebar-nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="4"/><path d="M3 21v-2a6 6 0 0 1 12 0v2M19 8v6m-3-3h6"/></svg><span class="sidebar-nav-label">Daftar</span></a>
                @endauth

                <!-- Mobile Hamburger Toggle Button -->
                <button type="button" class="mobile-menu-toggle" id="mobileMenuBtn" aria-label="Buka Menu Navigasi" aria-expanded="false">
                    <svg class="hamburger-icon" aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                    <svg class="close-icon" aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Navigation Drawer -->
    <div id="mobileNavDrawer" class="mobile-nav-drawer">
        <div class="mobile-nav-inner">
            <!-- Drawer Brand Header -->
            <div style="display: flex; align-items: center; justify-content: space-between; padding-bottom: 0.75rem; border-bottom: 1px solid var(--border-subtle); margin-bottom: 0.25rem;">
                <img decoding="async" src="/images/logo.svg" alt="Sinema Tegal" style="height: 48px; width: auto; object-fit: contain;">
                <span class="brand-badge">Platform Budaya</span>
            </div>
            <nav class="mobile-nav-links" aria-label="Navigasi seluler">
                <a href="{{ route('home') }}" class="mobile-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                    <span>Beranda</span>
                </a>
                <a href="{{ route('movies.index') }}" class="mobile-nav-link {{ request()->routeIs('movies.*') ? 'active' : '' }}">
                    <x-icon name="film" :size="18" />
                    <span>Sinema</span>
                </a>
                <a href="{{ route('music.index') }}" class="mobile-nav-link {{ request()->routeIs('music.*') ? 'active' : '' }}">
                    <x-icon name="music" :size="18" />
                    <span>Musik</span>
                </a>
                <a href="{{ route('subscriptions.index') }}" class="mobile-nav-link {{ request()->routeIs('subscriptions.*') ? 'active' : '' }}">
                    <x-icon name="crown" :size="18" />
                    <span>VIP Sebayu</span>
                </a>
                <a href="{{ route('tickets.mine') }}" class="mobile-nav-link {{ request()->routeIs('tickets.*') ? 'active' : '' }}">
                    <x-icon name="ticket" :size="18" />
                    <span>Tiket Saya</span>
                </a>
                <a href="{{ route('presentation') }}" class="mobile-nav-link {{ request()->routeIs('presentation') ? 'active' : '' }}">
                    <x-icon name="sparkles" :size="18" />
                    <span>Mode Presentasi</span>
                </a>
                @auth
                <a href="{{ route('wallet.index') }}" class="mobile-nav-link {{ request()->routeIs('wallet.*') ? 'active' : '' }}">
                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
                    <div style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                        <span>Dompet Bahari</span>
                        <span class="tabular-nums" style="font-weight: 700; color: var(--accent-emerald);">Rp {{ number_format(Auth::user()->wallet_balance, 0, ',', '.') }}</span>
                    </div>
                </a>
                @endauth
            </nav>

            <div class="mobile-nav-footer">
                @auth
                    <div class="mobile-user-profile">
                        <img decoding="async" src="{{ Auth::user()->avatar ?? 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100' }}" alt="Avatar {{ Auth::user()->name }}" class="user-avatar" style="width: 38px; height: 38px;">
                        <div style="flex: 1; min-width: 0;">
                            <div style="font-weight: 700; color: var(--text-main); font-size: 0.9rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ Auth::user()->name }}</div>
                            <div style="font-size: 0.75rem; color: var(--text-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ Auth::user()->email }}</div>
                        </div>
                        @if(Auth::user()->hasVipAccess())
                            <span class="badge badge-vip" style="font-size: 0.65rem;">VIP</span>
                        @endif
                    </div>
                    <form action="{{ route('logout') }}" method="POST" style="margin-top: 0.75rem;">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm" style="width: 100%; justify-content: center;">
                            Keluar dari Akun
                        </button>
                    </form>
                @else
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                        <a href="{{ route('login') }}" class="btn btn-secondary" style="justify-content: center;">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-primary" style="justify-content: center;">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>

    @endunless
    <!-- Flash Messages -->
    <div class="container" aria-live="polite">
        @if(session('success'))
            <div class="flash-message flash-success" role="status">
                <x-icon name="check-circle" :size="18" />
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="flash-message flash-error" role="alert">
                <x-icon name="alert-triangle" :size="18" />
                <span>{{ session('error') }}</span>
            </div>
        @endif
        @if(session('warning'))
            <div class="flash-message flash-warning" role="status">
                <x-icon name="info" :size="18" />
                <span>{{ session('warning') }}</span>
            </div>
        @endif
        @if(session('info'))
            <div class="flash-message flash-warning" role="status">
                <x-icon name="info" :size="18" />
                <span>{{ session('info') }}</span>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main id="mainContent" style="flex-grow: 1;">
        @unless(View::hasSection('hide_app_chrome'))
        <!-- Top Brand Header Bar -->
        <div class="container winamp-top-brand-bar" style="padding-top: 1rem; padding-bottom: 0.35rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
            <a href="{{ route('home') }}" style="display: inline-flex; align-items: center;">
                <img decoding="async" src="/images/logo.svg" alt="Bahari Pantura - Sinema Tegal" style="height: clamp(50px, 6vw, 68px); width: auto; object-fit: contain;">
            </a>
            <a href="{{ route('presentation') }}" class="btn btn-secondary btn-sm presentation-launch-btn">
                <x-icon name="sparkles" :size="15" />
                <span>Mode Presentasi</span>
            </a>
        </div>
        @endunless
        @yield('content')
    </main>

    @unless(View::hasSection('hide_app_chrome'))
    <!-- Editorial Cultural Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="site-footer-grid">
                <div>
                    <div style="margin-bottom: 0.85rem;">
                        <a href="{{ route('home') }}" style="display: inline-block;">
                            <img decoding="async" src="/images/logo.svg" alt="Sinema Tegal" style="height: 52px; width: auto; object-fit: contain;">
                        </a>
                    </div>
                    <p style="color: var(--text-muted); font-size: 0.88rem; line-height: 1.65; max-width: 34ch;">
                        Platform digital nguri-uri kabudayan Tegal: Tari Mistik Sintren Muarareja, Dokumenter Ki Enthus Susmono, Drama Komedi Ngapak, sarta tembang Pantura legendaris.
                    </p>
                </div>
                <div>
                    <h4 class="footer-heading">Kategori Budaya</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('movies.index', ['category' => 'tradisi-mistik-sintren']) }}">Kesenian Tari Sintren</a></li>
                        <li><a href="{{ route('movies.index', ['category' => 'wayang-cepak-ki-enthus']) }}">Wayang Cepak Ki Enthus</a></li>
                        <li><a href="{{ route('movies.index', ['category' => 'komedi-drama-ngapak']) }}">Sinema Komedi Ngapak</a></li>
                        <li><a href="{{ route('movies.index', ['category' => 'sejarah-budaya-bahari']) }}">Babad Ki Gede Sebayu</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="footer-heading">Layanan &amp; Fitur</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('subscriptions.index') }}">Paket Langganan VIP Wasgitel</a></li>
                        <li><a href="{{ route('movies.index', ['access' => 'ticket']) }}">Bioskop Tiket Premiere</a></li>
                        <li><a href="{{ route('music.index') }}">Arsip Nada Tegalan Pantura</a></li>
                        <li><a href="{{ route('wallet.index') }}">Dompet Bahari Digital</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="footer-heading">Filosofi Tegal</h4>
                    <div class="footer-quote-card">
                        <div class="footer-quote-title">
                            "Wasgitel: Wangi, Sepet, Legi, tur Kentel."
                        </div>
                        <div class="footer-quote-body">
                            Karakter khas wong Tegal: ceplas-ceplos nanging tulus, guyub rukun sinambi ngeteh poci tanah liat.
                        </div>
                    </div>
                </div>
            </div>
            <div class="site-footer-bottom">
                &copy; 2026 Sinema Tegal &bull; Platform Streaming &amp; Pelestarian Budaya Bahari
            </div>
        </div>
    </footer>

    <!-- Persistent Bottom Audio Player (Spotify / YouTube Music) -->
    <div id="bottomPlayer" class="bottom-player is-hidden" role="region" aria-label="Pemutar musik">
        <div class="player-inner">
            <!-- Left: Current Playing Info (Tap Cover to open Full-Screen iPod Player) -->
            <div id="openNowPlayingBtn" class="player-track-info player-track-trigger" role="button" tabindex="0" aria-label="Buka tampilan penuh pemutar musik" title="Ketuk cover untuk tampilan penuh">
                <div class="player-thumb-wrap">
                    <img decoding="async" id="playerThumb" src="https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=100" alt="Track Cover" class="player-thumb">
                    <span class="player-thumb-expand" aria-hidden="true">
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>
                    </span>
                </div>
                <div class="player-details">
                    <div id="playerTitle" class="player-track-title">Tegal Laka-Laka</div>
                    <div id="playerArtist" class="player-track-artist">Alm. Ki Enthus Susmono</div>
                </div>
                <div class="winamp-eq-bars" aria-hidden="true">
                    <span></span><span></span><span></span><span></span><span></span><span></span>
                </div>
            </div>

            <!-- Center: Controls & Timeline -->
            <div class="player-controls-wrap">
                <div class="player-buttons">
                    <button type="button" id="playerPrevBtn" class="player-ctrl-btn" title="Lagu Sebelumnya" aria-label="Lagu sebelumnya">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><polygon points="19 20 9 12 19 4 19 20"></polygon><line x1="5" y1="19" x2="5" y2="5" stroke="currentColor" stroke-width="2"></line></svg>
                    </button>
                    <button type="button" id="playerPlayBtn" class="player-play-btn" title="Putar/Jeda" aria-label="Putar atau jeda">
                        <span id="playerPlayIcon">&#9654;</span>
                    </button>
                    <button type="button" id="playerNextBtn" class="player-ctrl-btn" title="Lagu Berikutnya" aria-label="Lagu berikutnya">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 4 15 12 5 20 5 4"></polygon><line x1="19" y1="5" x2="19" y2="19" stroke="currentColor" stroke-width="2"></line></svg>
                    </button>
                </div>
                <div class="player-timeline">
                    <span id="playerCurrentTime">00:00</span>
                    <div id="playerSeekBar" class="seek-bar-container" role="slider" tabindex="0" aria-label="Posisi pemutaran audio" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" aria-valuetext="00:00">
                        <div id="playerSeekFill" class="seek-bar-fill"></div>
                    </div>
                    <span id="playerTotalTime">03:45</span>
                </div>
            </div>

            <!-- Right: Extra Actions & Volume -->
            <div class="player-extras">
                <button type="button" id="playlistToggleBtn" class="btn btn-secondary btn-sm playlist-toggle-btn" aria-expanded="false" aria-controls="rightPlaylistPanel">
                    Koleksi Musik
                </button>
                <button type="button" id="lyricsToggleBtn" class="btn btn-secondary btn-sm" aria-expanded="false" aria-controls="lyricsDrawer" style="font-size: 0.75rem; padding: 0.25rem 0.65rem;">
                    Lirik
                </button>
                <div class="volume-container">
                    <svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--text-muted);"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon><path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"></path></svg>
                    <input type="range" id="playerVolume" class="volume-slider" min="0" max="100" value="80" aria-label="Volume audio">
                </div>
            </div>
        </div>
        <section id="rightPlaylistPanel" class="right-playlist-panel" aria-label="Koleksi musik">
          <div class="playlist-sheet-header">
              <div class="playlist-sheet-top">
                  <div>
                      <div class="playlist-sheet-title">Koleksi Musik</div>
                      <div class="playlist-sheet-subtitle">5 album pilihan &bull; ketuk cover untuk layar penuh</div>
                  </div>
                  <button type="button" id="closePlaylistBtn" class="playlist-sheet-close" aria-label="Tutup Koleksi Musik">✕</button>
              </div>
              <div class="playlist-filter-tabs" role="tablist" aria-label="Filter album musik">
                  <button type="button" class="playlist-filter-tab is-active" data-playlist-filter="all" aria-pressed="true">Semua</button>
                  <button type="button" class="playlist-filter-tab" data-playlist-filter="tembang-dolanan" aria-pressed="false">Dolanan</button>
                  <button type="button" class="playlist-filter-tab" data-playlist-filter="musik-jawa" aria-pressed="false">Musik Jawa</button>
                  <button type="button" class="playlist-filter-tab" data-playlist-filter="lagu-populer" aria-pressed="false">Populer</button>
                  <button type="button" class="playlist-filter-tab" data-playlist-filter="cover-ajeng-febria" aria-pressed="false">Ajeng Febria</button>
                  <button type="button" class="playlist-filter-tab" data-playlist-filter="lagu-jawa-populer" aria-pressed="false">Jawa Populer</button>
              </div>
          </div>

          <div class="right-playlist-scroll">
          <section class="right-playlist-collection" data-playlist-group="tembang-dolanan" aria-labelledby="tembangDolananTitle">
            <div class="right-playlist-heading">
                <div>
                    <span class="right-playlist-eyebrow">KOLEKSI LAGU ANAK</span>
                    <h2 id="tembangDolananTitle">Tembang Dolanan</h2>
                    <p>Lagu Anak Tradisional</p>
                </div>
                @if($tembangDolananPlaylist)
                    <button type="button" class="playlist-play-all" onclick="window.playPlaylist({{ $tembangDolananPlaylist->id }})" aria-label="Putar semua Tembang Dolanan">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"></polygon></svg>
                    </button>
                @endif
            </div>

            @if($tembangDolananPlaylist && $tembangDolananPlaylist->tracks->isNotEmpty())
                <ol class="right-playlist-tracks">
                    @foreach($tembangDolananPlaylist->tracks as $index => $track)
                        <li>
                            <button type="button" class="tembang-dolanan-track" data-track-id="{{ $track->id }}" onclick="window.playTrackById({{ $track->id }})">
                                <span class="playlist-track-number tabular-nums">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="playlist-track-thumb-wrap" data-open-now-playing="{{ $track->id }}" title="Buka tampilan penuh album">
                                    <img loading="lazy" decoding="async" src="{{ $track->cover_url ?? '/images/logo-icon.svg' }}" alt="Cover {{ $track->title }}" class="playlist-track-thumb">
                                </span>
                                <span class="playlist-track-copy">
                                    <span class="playlist-track-title">{{ $track->title }}</span>
                                    <span class="playlist-track-artist">{{ $track->artist }}</span>
                                </span>
                                <span class="playlist-track-duration tabular-nums">{{ $track->duration_string }}</span>
                            </button>
                        </li>
                    @endforeach
                </ol>
                <p class="playlist-attribution">
                    Audio: <a href="https://commons.wikimedia.org/wiki/File:Gundul-Gundul_Pacul.ogg" target="_blank" rel="noopener">Putri Sari Wahyuningsih &amp; Sekar Kinanthi</a>,
                    <a href="https://commons.wikimedia.org/wiki/File:Gending_Lir-Ilir.ogg" target="_blank" rel="noopener">Dewinta Sanggar Seni Laras Siwi</a>, dan
                    <a href="https://commons.wikimedia.org/wiki/File:Cublak-Cublak_Suweng.ogg" target="_blank" rel="noopener">Kinanthi Nugroho &amp; Fandy Aprianto Rohman</a> (CC BY-SA 4.0).
                </p>
            @else
                <p class="playlist-empty">Koleksi lagu akan tampil setelah data playlist dimuat.</p>
            @endif
          </section>

          <section class="right-playlist-collection" data-playlist-group="musik-jawa" aria-labelledby="musikJawaTitle">
            <div class="right-playlist-heading">
                <div>
                    <span class="right-playlist-eyebrow">PILIHAN LAGU JAWA</span>
                    <h2 id="musikJawaTitle">Musik Jawa</h2>
                    <p>Tembang klasik &amp; populer</p>
                </div>
                @if($musikJawaPlaylist)
                    <button type="button" class="playlist-play-all" onclick="window.playPlaylist({{ $musikJawaPlaylist->id }})" aria-label="Putar semua Musik Jawa">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"></polygon></svg>
                    </button>
                @endif
            </div>

            @if($musikJawaPlaylist && $musikJawaPlaylist->tracks->isNotEmpty())
                <ol class="right-playlist-tracks">
                    @foreach($musikJawaPlaylist->tracks as $index => $track)
                        <li>
                            <button type="button" class="musik-jawa-track" data-track-id="{{ $track->id }}" onclick="window.playTrackById({{ $track->id }})">
                                <span class="playlist-track-number tabular-nums">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="playlist-track-thumb-wrap" data-open-now-playing="{{ $track->id }}" title="Buka tampilan penuh album">
                                    <img loading="lazy" decoding="async" src="{{ $track->cover_url ?? '/images/logo-icon.svg' }}" alt="Cover {{ $track->title }}" class="playlist-track-thumb">
                                </span>
                                <span class="playlist-track-copy">
                                    <span class="playlist-track-title">{{ $track->title }}</span>
                                    <span class="playlist-track-artist">{{ $track->artist }}</span>
                                </span>
                                <span class="playlist-track-duration tabular-nums">{{ $track->duration_string }}</span>
                            </button>
                        </li>
                    @endforeach
                </ol>
                <p class="playlist-attribution">
                    Berkas MP3 lokal pilihan pengguna.
                </p>
            @else
                <p class="playlist-empty">Koleksi Musik Jawa akan tampil setelah data playlist dimuat.</p>
            @endif
          </section>

          <section class="right-playlist-collection" data-playlist-group="lagu-populer" aria-labelledby="laguPopulerTitle">
            <div class="right-playlist-heading">
                <div>
                    <span class="right-playlist-eyebrow">ALBUM PILIHAN</span>
                    <h2 id="laguPopulerTitle">Lagu Populer</h2>
                    <p>Koleksi hits pilihan YouTube Music</p>
                </div>
                @if($laguPopulerPlaylist)
                    <button type="button" class="playlist-play-all" onclick="window.playPlaylist({{ $laguPopulerPlaylist->id }})" aria-label="Putar semua Lagu Populer">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"></polygon></svg>
                    </button>
                @endif
            </div>

            @if($laguPopulerPlaylist && $laguPopulerPlaylist->tracks->isNotEmpty())
                <ol class="right-playlist-tracks">
                    @foreach($laguPopulerPlaylist->tracks as $index => $track)
                        <li>
                            <button type="button" class="lagu-populer-track" data-track-id="{{ $track->id }}" onclick="window.playTrackById({{ $track->id }})">
                                <span class="playlist-track-number tabular-nums">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="playlist-track-thumb-wrap" data-open-now-playing="{{ $track->id }}" title="Buka tampilan penuh album">
                                    <img loading="lazy" decoding="async" src="{{ $track->cover_url ?? '/images/logo-icon.svg' }}" alt="Cover {{ $track->title }}" class="playlist-track-thumb">
                                </span>
                                <span class="playlist-track-copy">
                                    <span class="playlist-track-title">{{ $track->title }}</span>
                                    <span class="playlist-track-artist">{{ $track->artist }}</span>
                                </span>
                                <span class="playlist-track-duration tabular-nums">{{ $track->duration_string }}</span>
                            </button>
                        </li>
                    @endforeach
                </ol>
                <p class="playlist-attribution">
                    Diputar melalui sematan resmi YouTube Music.
                </p>
            @else
                <p class="playlist-empty">Koleksi Lagu Populer akan tampil setelah data playlist dimuat.</p>
            @endif
          </section>

          <section class="right-playlist-collection" data-playlist-group="cover-ajeng-febria" aria-labelledby="coverAjengFebriaTitle">
            <div class="right-playlist-heading">
                <div>
                    <span class="right-playlist-eyebrow">ALBUM COVER</span>
                    <h2 id="coverAjengFebriaTitle">Cover Ajeng Febria</h2>
                    <p>Koleksi cover pilihan YouTube Music</p>
                </div>
                @if($coverAjengFebriaPlaylist)
                    <button type="button" class="playlist-play-all" onclick="window.playPlaylist({{ $coverAjengFebriaPlaylist->id }})" aria-label="Putar semua Cover Ajeng Febria">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"></polygon></svg>
                    </button>
                @endif
            </div>

            @if($coverAjengFebriaPlaylist && $coverAjengFebriaPlaylist->tracks->isNotEmpty())
                <ol class="right-playlist-tracks">
                    @foreach($coverAjengFebriaPlaylist->tracks as $index => $track)
                        <li>
                            <button type="button" class="ajeng-febria-track" data-track-id="{{ $track->id }}" onclick="window.playTrackById({{ $track->id }})">
                                <span class="playlist-track-number tabular-nums">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="playlist-track-thumb-wrap" data-open-now-playing="{{ $track->id }}" title="Buka tampilan penuh album">
                                    <img loading="lazy" decoding="async" src="{{ $track->cover_url ?? '/images/logo-icon.svg' }}" alt="Cover {{ $track->title }}" class="playlist-track-thumb">
                                </span>
                                <span class="playlist-track-copy">
                                    <span class="playlist-track-title">{{ $track->title }}</span>
                                    <span class="playlist-track-artist">{{ $track->artist }}</span>
                                </span>
                                <span class="playlist-track-duration tabular-nums">{{ $track->duration_string }}</span>
                            </button>
                        </li>
                    @endforeach
                </ol>
                <p class="playlist-attribution">
                    Diputar melalui sematan resmi YouTube Music.
                </p>
            @else
                <p class="playlist-empty">Koleksi Cover Ajeng Febria akan tampil setelah data playlist dimuat.</p>
            @endif
          </section>

          <section class="right-playlist-collection" data-playlist-group="lagu-jawa-populer" aria-labelledby="laguJawaPopulerTitle">
            <div class="right-playlist-heading">
                <div>
                    <span class="right-playlist-eyebrow">KOLEKSI HITS JAWA</span>
                    <h2 id="laguJawaPopulerTitle">Lagu Jawa Populer</h2>
                    <p>15 tembang Jawa pilihan YouTube Music</p>
                </div>
                @if($laguJawaPopulerPlaylist)
                    <button type="button" class="playlist-play-all" onclick="window.playPlaylist({{ $laguJawaPopulerPlaylist->id }})" aria-label="Putar semua Lagu Jawa Populer">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"></polygon></svg>
                    </button>
                @endif
            </div>

            @if($laguJawaPopulerPlaylist && $laguJawaPopulerPlaylist->tracks->isNotEmpty())
                <ol class="right-playlist-tracks">
                    @foreach($laguJawaPopulerPlaylist->tracks as $index => $track)
                        <li>
                            <button type="button" class="lagu-jawa-populer-track" data-track-id="{{ $track->id }}" onclick="window.playTrackById({{ $track->id }})">
                                <span class="playlist-track-number tabular-nums">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="playlist-track-thumb-wrap" data-open-now-playing="{{ $track->id }}" title="Buka tampilan penuh album">
                                    <img loading="lazy" decoding="async" src="{{ $track->cover_url ?? '/images/logo-icon.svg' }}" alt="Cover {{ $track->title }}" class="playlist-track-thumb">
                                </span>
                                <span class="playlist-track-copy">
                                    <span class="playlist-track-title">{{ $track->title }}</span>
                                    <span class="playlist-track-artist">{{ $track->artist }}</span>
                                </span>
                                <span class="playlist-track-duration tabular-nums">{{ $track->duration_string }}</span>
                            </button>
                        </li>
                    @endforeach
                </ol>
                <p class="playlist-attribution">
                    Diputar melalui sematan resmi YouTube Music.
                </p>
            @else
                <p class="playlist-empty">Koleksi Lagu Jawa Populer akan tampil setelah data playlist dimuat.</p>
            @endif
          </section>
          </div>
        </section>
    </div>

    <!-- Full-Screen iPod / Apple Music Now Playing View -->
    <div id="nowPlayingOverlay" class="np-overlay" role="dialog" aria-modal="true" aria-labelledby="npTitle" aria-hidden="true">
        <div id="npAmbientBg" class="np-ambient-bg" aria-hidden="true"></div>
        <div class="np-shell">
            <div class="np-drag-handle" aria-hidden="true"></div>
            <div class="np-topbar">
                <button type="button" id="closeNowPlayingBtn" class="np-icon-btn" aria-label="Tutup tampilan penuh pemutar musik">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <div class="np-topbar-meta">
                    <span class="np-topbar-eyebrow">SEDANG DIPUTAR</span>
                    <span id="npAlbumLabel" class="np-topbar-album">Sinema Tegal Audio</span>
                </div>
                <button type="button" id="npLyricsBtn" class="np-pill-btn" aria-label="Buka lirik lagu" aria-pressed="false">Lirik</button>
            </div>

            <div class="np-artwork-stage">
                <div class="np-artwork-frame">
                    <img id="npCoverArt" src="/images/logo-icon.svg" alt="Cover album" class="np-artwork-img">
                </div>
                <div id="npLyricsPane" class="np-lyrics-pane" role="region" aria-label="Lirik lagu">
                    <div id="npLyricsBody" class="np-lyrics-body">Memuat lirik...</div>
                </div>
            </div>

            <div class="np-track-meta">
                <h2 id="npTitle" class="np-title">Tegal Laka-Laka</h2>
                <p id="npArtist" class="np-artist">Alm. Ki Enthus Susmono</p>
            </div>

            <!-- iPod-style Duration Scrubber -->
            <div class="np-scrubber-wrap">
                <input type="range" id="npSeekSlider" class="np-seek-slider" min="0" max="1000" value="0" aria-label="Geser durasi lagu">
                <div class="np-time-row tabular-nums">
                    <span id="npCurrentTime">00:00</span>
                    <span id="npTotalTime">00:00</span>
                </div>
            </div>

            <!-- Classic iPod Transport Controls -->
            <div class="np-controls">
                <button type="button" id="npPrevBtn" class="np-transport-btn" aria-label="Lagu sebelumnya" title="Sebelumnya">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><polygon points="19 20 9 12 19 4 19 20"/><rect x="4" y="5" width="2.5" height="14" rx="1"/></svg>
                </button>
                <button type="button" id="npPlayBtn" class="np-play-btn" aria-label="Putar atau jeda" title="Putar / Jeda">
                    <svg id="npPlaySvg" width="30" height="30" viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                    <svg id="npPauseSvg" width="30" height="30" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="4" width="4" height="16" rx="1"/><rect x="14" y="4" width="4" height="16" rx="1"/></svg>
                </button>
                <button type="button" id="npNextBtn" class="np-transport-btn" aria-label="Lagu berikutnya" title="Berikutnya">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 4 15 12 5 20 5 4"/><rect x="17.5" y="5" width="2.5" height="14" rx="1"/></svg>
                </button>
            </div>

            <!-- Volume Bar & Queue Shortcut -->
            <div class="np-footer-bar">
                <div class="np-volume-row">
                    <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/></svg>
                    <input type="range" id="npVolumeSlider" class="np-volume-slider" min="0" max="100" value="80" aria-label="Atur volume">
                    <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14"/></svg>
                </div>
                <button type="button" id="npQueueBtn" class="np-queue-btn">
                    <x-icon name="music" :size="15" />
                    <span>Koleksi Musik</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Lyrics Drawer (Ngapak & Terjemahan) -->
    <div id="lyricsDrawer" class="lyrics-drawer" role="dialog" aria-modal="false" aria-labelledby="lyricsTitle">
        <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid var(--border-subtle); padding-bottom: 0.75rem;">
            <div>
                <h4 id="lyricsTitle" style="font-size: 1rem; color: var(--text-main);">Lirik Tembang</h4>
                <div style="font-size: 0.75rem; color: var(--gold-500);">Dialek Asli Tegal &amp; Terjemahan</div>
            </div>
            <button type="button" id="closeLyricsBtn" aria-label="Tutup panel lirik" style="background: transparent; border: none; color: var(--text-muted); font-size: 1.25rem; cursor: pointer;">✕</button>
        </div>
        <div id="lyricsContent" class="lyrics-content">
            Pilih lagu dhisit nggo ndeleng lirik lan maknane.
        </div>
    </div>

    <!-- Streamax-Style Mobile Bottom Tab Navigation -->
    <nav class="mobile-bottom-tabs" aria-label="Navigasi bawah seluler">
        <a href="{{ route('home') }}" class="mobile-bottom-tab {{ request()->routeIs('home') ? 'is-active' : '' }}" @if(request()->routeIs('home')) aria-current="page" @endif>
            <x-icon name="home" :size="20" />
            <span>Beranda</span>
        </a>
        <a href="{{ route('movies.index') }}" class="mobile-bottom-tab {{ request()->routeIs('movies.*') ? 'is-active' : '' }}" @if(request()->routeIs('movies.*')) aria-current="page" @endif>
            <x-icon name="film" :size="20" />
            <span>Sinema</span>
        </a>
        <a href="{{ route('music.index') }}" class="mobile-bottom-tab {{ request()->routeIs('music.*') ? 'is-active' : '' }}" @if(request()->routeIs('music.*')) aria-current="page" @endif>
            <x-icon name="music" :size="20" />
            <span>Musik</span>
        </a>
        <a href="{{ route('subscriptions.index') }}" class="mobile-bottom-tab {{ request()->routeIs('subscriptions.*') ? 'is-active' : '' }}" @if(request()->routeIs('subscriptions.*')) aria-current="page" @endif>
            <x-icon name="crown" :size="20" />
            <span>VIP</span>
        </a>
        <a href="{{ route('tickets.mine') }}" class="mobile-bottom-tab {{ request()->routeIs('tickets.*') ? 'is-active' : '' }}" @if(request()->routeIs('tickets.*')) aria-current="page" @endif>
            <x-icon name="ticket" :size="20" />
            <span>Tiket</span>
        </a>
    </nav>
    @endunless

    <!-- Global Paywall & VIP Modal (For Audio/Movies) -->
    <div id="paywallModal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="paywallModalTitle">
        <div class="modal-box">
            <button type="button" class="modal-close" aria-label="Tutup dialog VIP">✕</button>
            <div style="text-align: center;">
                <div class="paywall-modal-emblem">
                    <x-icon name="lock" :size="24" />
                </div>
                <h3 id="paywallModalTitle" style="font-size: 1.4rem; color: var(--text-main); margin-bottom: 0.5rem;">Konten Eksklusif VIP Sebayu</h3>
                <p id="paywallMessage" style="color: var(--text-muted); font-size: 0.92rem; margin-bottom: 1.5rem;">
                    Konten kiye kusus kanggone Anggota Langganan VIP Dulur Wasgitel.
                </p>
                <div style="background: var(--bg-subtle); border: 1px solid var(--border-subtle); border-radius: 12px; padding: 1rem; margin-bottom: 1.5rem; text-align: left; font-size: 0.85rem; color: var(--text-body);">
                    <div style="font-weight: 700; color: var(--gold-500); margin-bottom: 0.35rem;">Keuntungan VIP:</div>
                    <div>&#10003; Bebas nonton kabeh film &amp; arsip wayang cepak langka</div>
                    <div>&#10003; Audio kualitas dhuwur (Hi-Fi 320kbps) tanpa wates</div>
                    <div>&#10003; Diskon tuku tiket film premiere bioskop rakyat</div>
                </div>
                <div style="display: flex; gap: 0.75rem;">
                    <a href="{{ route('subscriptions.index') }}" class="btn btn-primary" style="flex: 1;">
                        <x-icon name="crown" :size="16" />
                        <span>Langganan Saiki (Mulai Rp 29.000)</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Global Accessible Confirmation Dialog (Replaces native browser confirm()) -->
    <div id="confirmActionModal" class="modal-backdrop" role="alertdialog" aria-modal="true" aria-labelledby="confirmModalTitle" aria-describedby="confirmModalDesc">
        <div class="modal-box" style="max-width: 440px;">
            <button type="button" class="modal-close" id="confirmModalCloseBtn" aria-label="Tutup dialog konfirmasi">✕</button>
            <div style="display: flex; align-items: flex-start; gap: 0.85rem; margin-bottom: 1.25rem;">
                <div class="confirm-modal-icon" aria-hidden="true">
                    <x-icon name="alert-triangle" :size="20" />
                </div>
                <div>
                    <h3 id="confirmModalTitle" style="font-size: 1.18rem; color: var(--text-main); font-weight: 800; margin-bottom: 0.35rem;">Konfirmasi Tindakan</h3>
                    <p id="confirmModalDesc" style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.55; margin: 0;">Apakah Anda yakin ingin melanjutkan tindakan ini?</p>
                </div>
            </div>
            <div class="confirm-modal-actions">
                <button type="button" id="confirmModalCancelBtn" class="btn btn-secondary">Batal</button>
                <button type="button" id="confirmModalProceedBtn" class="btn btn-crimson">Ya, Lanjutkan</button>
            </div>
        </div>
    </div>

    <!-- Global Cinematic Video Preview Modal -->
    <div id="videoPreviewModal" class="video-preview-modal" role="dialog" aria-modal="true" aria-labelledby="videoModalTitle" style="display: none;">
        <div class="video-preview-backdrop" onclick="closeTrailerModal()"></div>
        <div class="video-preview-dialog">
            <div class="video-preview-header">
                <div style="display: flex; align-items: center; gap: 0.65rem;">
                    <span class="badge badge-crimson" style="font-size: 0.65rem; padding: 2px 8px; border-radius: 9999px;">CUPLIKAN RESMI</span>
                    <h3 id="videoModalTitle" class="video-preview-title">Cuplikan Film</h3>
                </div>
                <button type="button" class="video-preview-close" onclick="closeTrailerModal()" aria-label="Tutup Cuplikan">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>
            <div class="video-preview-player-wrap">
                <video id="videoModalPlayer" playsinline controls preload="metadata"></video>
            </div>
            <div class="video-preview-footer">
                <span style="font-size: 0.78rem; color: #94a3b8; display: flex; align-items: center; gap: 0.4rem;">
                    <span style="width: 8px; height: 8px; border-radius: 50%; background: #22c55e; display: inline-block;"></span>
                    Sinema Tegal • Pratinjau Kualitas HD
                </span>
                <a id="videoModalActionBtn" href="#" class="btn btn-primary btn-sm">
                    Buka Halaman Film →
                </a>
            </div>
        </div>
    </div>

    <!-- Scripts (Root Relative) -->
    <script src="/js/audio-player.js?v={{ filemtime(public_path('js/audio-player.js')) }}"></script>
    <script>
        // Global Video Trailer Modal Controller (Supports YouTube & Local MP4)
        window.openTrailerModal = function(title, trailerUrl, movieUrl) {
            const modal = document.getElementById('videoPreviewModal');
            const wrap = modal.querySelector('.video-preview-player-wrap');
            const titleEl = document.getElementById('videoModalTitle');
            const actionBtn = document.getElementById('videoModalActionBtn');
            if (!modal || !wrap) return;
            
            titleEl.textContent = title || 'Cuplikan Film';

            // Detect YouTube URL
            const ytMatch = (trailerUrl || '').match(/(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=|watch\?.+&v=))([\w-]{11})/);
            if (ytMatch && ytMatch[1]) {
                wrap.innerHTML = `<iframe src="https://www.youtube-nocookie.com/embed/${ytMatch[1]}?autoplay=1&rel=0" style="width:100%;height:100%;border:none;border-radius:12px;aspect-ratio:16/9;" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>`;
            } else {
                wrap.innerHTML = `<video id="videoModalPlayer" playsinline controls preload="metadata" style="width:100%;height:100%;border-radius:12px;" src="${trailerUrl}"></video>`;
                const player = wrap.querySelector('video');
                if (player) player.play().catch(() => {});
            }

            if (actionBtn && movieUrl) {
                actionBtn.href = movieUrl;
                actionBtn.style.display = 'inline-flex';
            } else if (actionBtn) {
                actionBtn.style.display = 'none';
            }
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        };

        window.closeTrailerModal = function() {
            const modal = document.getElementById('videoPreviewModal');
            if (!modal) return;
            const wrap = modal.querySelector('.video-preview-player-wrap');
            if (wrap) wrap.innerHTML = '';
            modal.style.display = 'none';
            document.body.style.overflow = '';
        };

        document.addEventListener('keydown', (e) => {
            if (e.key !== 'Escape') return;
            window.closeTrailerModal();
            document.querySelectorAll('.modal-backdrop.is-open').forEach((m) => m.classList.remove('is-open'));
            const lyricsDrawer = document.getElementById('lyricsDrawer');
            const lyricsBtn = document.getElementById('lyricsToggleBtn');
            if (lyricsDrawer && lyricsDrawer.classList.contains('is-open')) {
                lyricsDrawer.classList.remove('is-open');
                if (lyricsBtn) lyricsBtn.setAttribute('aria-expanded', 'false');
            }
            const bottomPlayer = document.getElementById('bottomPlayer');
            const playlistBtn = document.getElementById('playlistToggleBtn');
            if (bottomPlayer && bottomPlayer.classList.contains('playlist-is-open')) {
                bottomPlayer.classList.remove('playlist-is-open');
                if (playlistBtn) playlistBtn.setAttribute('aria-expanded', 'false');
            }
        });
        document.addEventListener('DOMContentLoaded', () => {
            // Streamax Playlist Sheet: close button, outside click & album filter tabs
            const bottomPlayerEl = document.getElementById('bottomPlayer');
            const playlistToggleEl = document.getElementById('playlistToggleBtn');
            const closePlaylistBtn = document.getElementById('closePlaylistBtn');
            const playlistScroll = document.querySelector('#rightPlaylistPanel .right-playlist-scroll');
            const playlistFilterBtns = document.querySelectorAll('[data-playlist-filter]');
            const playlistGroups = document.querySelectorAll('.right-playlist-collection[data-playlist-group]');

            const closePlaylistSheet = () => {
                if (bottomPlayerEl) bottomPlayerEl.classList.remove('playlist-is-open');
                if (playlistToggleEl) playlistToggleEl.setAttribute('aria-expanded', 'false');
            };

            if (closePlaylistBtn) {
                closePlaylistBtn.addEventListener('click', closePlaylistSheet);
            }

            document.addEventListener('click', (e) => {
                if (bottomPlayerEl && bottomPlayerEl.classList.contains('playlist-is-open') && !bottomPlayerEl.contains(e.target)) {
                    closePlaylistSheet();
                }
            });

            playlistFilterBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const target = btn.getAttribute('data-playlist-filter');
                    playlistFilterBtns.forEach((b) => {
                        const active = b === btn;
                        b.classList.toggle('is-active', active);
                        b.setAttribute('aria-pressed', String(active));
                    });
                    playlistGroups.forEach((group) => {
                        const match = target === 'all' || group.getAttribute('data-playlist-group') === target;
                        group.hidden = !match;
                    });
                    if (playlistScroll) playlistScroll.scrollTop = 0;
                });
            });

            // Backdrop click-outside to close modals
            document.querySelectorAll('.modal-backdrop').forEach((backdrop) => {
                backdrop.addEventListener('click', (e) => {
                    if (e.target === backdrop) {
                        backdrop.classList.remove('is-open');
                    }
                });
            });

            // Password visibility toggle buttons
            document.querySelectorAll('[data-password-toggle]').forEach((toggleBtn) => {
                toggleBtn.addEventListener('click', () => {
                    const targetId = toggleBtn.getAttribute('data-password-toggle');
                    const input = document.getElementById(targetId);
                    if (!input) return;
                    const showing = input.type === 'password';
                    input.type = showing ? 'text' : 'password';
                    toggleBtn.setAttribute('aria-pressed', String(showing));
                    toggleBtn.setAttribute('aria-label', showing ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                    const iconShow = toggleBtn.querySelector('.icon-show');
                    const iconHide = toggleBtn.querySelector('.icon-hide');
                    if (iconShow) iconShow.hidden = showing;
                    if (iconHide) iconHide.hidden = !showing;
                });
            });

            // Accessible Confirmation Dialog for destructive actions (replaces native confirm())
            const confirmModal = document.getElementById('confirmActionModal');
            const confirmTitleEl = document.getElementById('confirmModalTitle');
            const confirmDescEl = document.getElementById('confirmModalDesc');
            const confirmProceedBtn = document.getElementById('confirmModalProceedBtn');
            const confirmCancelBtn = document.getElementById('confirmModalCancelBtn');
            const confirmCloseBtn = document.getElementById('confirmModalCloseBtn');
            let pendingConfirmForm = null;

            const closeConfirmModal = () => {
                if (confirmModal) confirmModal.classList.remove('is-open');
                pendingConfirmForm = null;
            };

            if (confirmCancelBtn) confirmCancelBtn.addEventListener('click', closeConfirmModal);
            if (confirmCloseBtn) confirmCloseBtn.addEventListener('click', closeConfirmModal);
            if (confirmProceedBtn) {
                confirmProceedBtn.addEventListener('click', () => {
                    if (!pendingConfirmForm) return;
                    const formToSubmit = pendingConfirmForm;
                    formToSubmit.dataset.confirmed = '1';
                    closeConfirmModal();
                    if (typeof formToSubmit.requestSubmit === 'function') {
                        formToSubmit.requestSubmit();
                    } else {
                        formToSubmit.submit();
                    }
                });
            }

            // Form submission confirmation + double-submit loading guard
            document.addEventListener('submit', (e) => {
                const form = e.target;
                if (!(form instanceof HTMLFormElement)) return;

                const confirmMsg = form.getAttribute('data-confirm-message');
                if (confirmMsg && form.dataset.confirmed !== '1' && confirmModal) {
                    e.preventDefault();
                    pendingConfirmForm = form;
                    if (confirmTitleEl) {
                        confirmTitleEl.textContent = form.getAttribute('data-confirm-title') || 'Konfirmasi Tindakan';
                    }
                    if (confirmDescEl) {
                        confirmDescEl.textContent = confirmMsg;
                    }
                    if (confirmProceedBtn) {
                        confirmProceedBtn.textContent = form.getAttribute('data-confirm-label') || 'Ya, Lanjutkan';
                    }
                    confirmModal.classList.add('is-open');
                    if (confirmCancelBtn) confirmCancelBtn.focus();
                    return;
                }

                const submitBtn = e.submitter || form.querySelector('button[type="submit"][data-loading-text]');
                if (submitBtn && submitBtn.hasAttribute('data-loading-text')) {
                    if (submitBtn.dataset.submitting === '1') {
                        e.preventDefault();
                        return;
                    }
                    submitBtn.dataset.submitting = '1';
                    submitBtn.dataset.originalHtml = submitBtn.innerHTML;
                    submitBtn.classList.add('is-loading');
                    submitBtn.setAttribute('aria-busy', 'true');
                    submitBtn.disabled = true;
                    submitBtn.textContent = submitBtn.getAttribute('data-loading-text');
                }
            });

            // Restore buttons if browser navigates back via bfcache
            window.addEventListener('pageshow', () => {
                document.querySelectorAll('button[data-submitting="1"]').forEach((btn) => {
                    btn.dataset.submitting = '0';
                    btn.classList.remove('is-loading');
                    btn.removeAttribute('aria-busy');
                    btn.disabled = false;
                    if (btn.dataset.originalHtml) {
                        btn.innerHTML = btn.dataset.originalHtml;
                    }
                });
            });

            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const mobileNavDrawer = document.getElementById('mobileNavDrawer');
            if (mobileMenuBtn && mobileNavDrawer) {
                const hamburgerIcon = mobileMenuBtn.querySelector('.hamburger-icon');
                const closeIcon = mobileMenuBtn.querySelector('.close-icon');

                mobileMenuBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isOpen = mobileNavDrawer.classList.toggle('is-open');
                    mobileMenuBtn.setAttribute('aria-expanded', isOpen);
                    if (hamburgerIcon) hamburgerIcon.style.display = isOpen ? 'none' : 'block';
                    if (closeIcon) closeIcon.style.display = isOpen ? 'block' : 'none';
                });

                // Close when clicking outside
                document.addEventListener('click', (e) => {
                    if (mobileNavDrawer.classList.contains('is-open') && 
                        !mobileNavDrawer.contains(e.target) && 
                        !mobileMenuBtn.contains(e.target)) {
                        mobileNavDrawer.classList.remove('is-open');
                        mobileMenuBtn.setAttribute('aria-expanded', 'false');
                        if (hamburgerIcon) hamburgerIcon.style.display = 'block';
                        if (closeIcon) closeIcon.style.display = 'none';
                    }
                });

                // Close on escape key
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && mobileNavDrawer.classList.contains('is-open')) {
                        mobileNavDrawer.classList.remove('is-open');
                        mobileMenuBtn.setAttribute('aria-expanded', 'false');
                        if (hamburgerIcon) hamburgerIcon.style.display = 'block';
                        if (closeIcon) closeIcon.style.display = 'none';
                    }
                });
            }

            // ==========================================================================
            // Hover-to-Play Video Trailer on Movie Poster Cards (Honors Reduced Motion)
            // ==========================================================================
            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            let activePlayingWrap = null;

            if (!prefersReducedMotion) {
                document.querySelectorAll('.movie-card').forEach(card => {
                    const wrap = card.querySelector('.movie-poster-wrap');
                    if (!wrap) return;
                    const trailerUrl = wrap.dataset.trailer;
                    if (!trailerUrl) return;

                    card.addEventListener('mouseenter', () => {
                        if (activePlayingWrap && activePlayingWrap !== wrap) {
                            stopPosterVideo(activePlayingWrap);
                        }
                        let video = wrap.querySelector('.movie-card-video');
                        if (!video) {
                            video = document.createElement('video');
                            video.className = 'movie-card-video';
                            video.muted = true;
                            video.defaultMuted = true;
                            video.playsInline = true;
                            video.loop = true;
                            video.setAttribute('muted', '');
                            video.setAttribute('playsinline', '');
                            video.setAttribute('webkit-playsinline', '');
                            video.preload = 'none';
                            video.src = trailerUrl;
                            wrap.insertBefore(video, wrap.firstChild);
                        }
                        wrap.classList.add('is-playing-video');
                        activePlayingWrap = wrap;

                        video.play().catch(() => {});
                    });

                    card.addEventListener('mouseleave', () => {
                        stopPosterVideo(wrap);
                    });
                });
            }

            function stopPosterVideo(wrap) {
                if (!wrap) return;
                wrap.classList.remove('is-playing-video');
                const video = wrap.querySelector('.movie-card-video');
                if (video) {
                    video.pause();
                    video.currentTime = 0;
                }
                if (activePlayingWrap === wrap) {
                    activePlayingWrap = null;
                }
            }
        });
    </script>
    <script>
        // Non-intrusive accessible toast helper (replaces blocking alert() dialogs)
        window.showSinemaToast = function(message) {
            let region = document.getElementById('sinemaToastRegion');
            if (!region) {
                region = document.createElement('div');
                region.id = 'sinemaToastRegion';
                region.className = 'sinema-toast-region';
                region.setAttribute('aria-live', 'polite');
                region.setAttribute('role', 'status');
                document.body.appendChild(region);
            }
            const toast = document.createElement('div');
            toast.className = 'sinema-toast';
            toast.textContent = message;
            region.appendChild(toast);
            requestAnimationFrame(() => toast.classList.add('is-visible'));
            setTimeout(() => {
                toast.classList.remove('is-visible');
                setTimeout(() => toast.remove(), 220);
            }, 3000);
        };
    </script>
    @yield('scripts')
</body>
</html>
