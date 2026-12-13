@extends('layouts.app')

@section('title', 'Beranda - Sinema Tegal Streaming & Nada Tegalan')

@section('content')
<!-- Cinematic First-Visit Website Sneak Peek Trailer Overlay -->
<div id="siteIntroTrailer" class="site-intro-overlay" role="dialog" aria-modal="true" aria-label="Preview Trailer Sinema Tegal" aria-hidden="true">
    <video id="introBgVideo" class="site-intro-video" muted playsinline loop preload="metadata" poster="/images/poster-sintren.jpg">
        <source src="/videos/trailer-sintren.mp4" type="video/mp4">
    </video>
    <div class="site-intro-vignette" aria-hidden="true"></div>

    <div class="site-intro-stage">
        <!-- Top Story-Style Chapter Progress Bar -->
        <div class="site-intro-topbar">
            <div class="site-intro-segments" role="tablist" aria-label="Babak Preview Trailer">
                <button type="button" class="site-intro-seg" data-intro-jump="0" aria-label="Babak 1: Pembuka"><span class="site-intro-seg-fill"></span></button>
                <button type="button" class="site-intro-seg" data-intro-jump="1" aria-label="Babak 2: Film Lokal"><span class="site-intro-seg-fill"></span></button>
                <button type="button" class="site-intro-seg" data-intro-jump="2" aria-label="Babak 3: Musik & Lirik"><span class="site-intro-seg-fill"></span></button>
                <button type="button" class="site-intro-seg" data-intro-jump="3" aria-label="Babak 4: Multi-Skin"><span class="site-intro-seg-fill"></span></button>
            </div>
            <div class="site-intro-top-actions">
                <button type="button" id="introMuteBtn" class="site-intro-chip-btn" aria-label="Nyalakan atau bisukan suara trailer">🔇 Suara</button>
                <button type="button" id="skipIntroBtn" class="site-intro-chip-btn">Lewati Intro ✕</button>
            </div>
        </div>

        <!-- 4 Cinematic Sneak Peek Scenes -->
        <div class="site-intro-scenes">
            <!-- Scene 1: Brand Reveal -->
            <div class="site-intro-scene is-active" data-intro-scene="0">
                <span class="site-intro-eyebrow">SNEAK PEEK • OFFICIAL TRAILER</span>
                <img src="/images/logo.svg" alt="Sinema Tegal" class="site-intro-logo">
                <h1 class="site-intro-heading">Bioskop Digital &amp; Nada Budaya Pantura</h1>
                <p class="site-intro-sub">Menghadirkan sinema khas Tegal, wayang cepak, komedi ngapak, dan musik Jawa dalam satu layar sinematik.</p>
            </div>

            <!-- Scene 2: Movies Showcase -->
            <div class="site-intro-scene" data-intro-scene="1">
                <span class="site-intro-eyebrow">01 • SINEMA &amp; TIKET PREMIERE</span>
                <div class="site-intro-posters" aria-hidden="true">
                    <img src="/images/poster-enthus.jpg" alt="" class="intro-poster p-left">
                    <img src="{{ $featuredMovie?->poster_url ?? '/images/poster-sintren.jpg' }}" alt="" class="intro-poster p-center">
                    <img src="/images/poster-warteg.jpg" alt="" class="intro-poster p-right">
                </div>
                <h2 class="site-intro-heading">Karya Lokal Rasa Bioskop Rakyat</h2>
                <p class="site-intro-sub">Tonton <strong>{{ $featuredMovie?->title ?? 'Sintren: Tembang Asmara Muarareja' }}</strong>, cuplikan HD, dan koleksi film budaya pilihan.</p>
            </div>

            <!-- Scene 3: Music & Live Synced Lyrics -->
            <div class="site-intro-scene" data-intro-scene="2">
                <span class="site-intro-eyebrow">02 • NADA TEGALAN &amp; LIRIK REAL-TIME</span>
                <div class="site-intro-lyric-card" aria-hidden="true">
                    <div class="intro-eq-bars"><span></span><span></span><span></span><span></span><span></span></div>
                    <div class="intro-lyric-dim">Bengawan Solo, riwayatmu ini...</div>
                    <div class="intro-lyric-live">Sedari dulu jadi perhatian insani</div>
                    <div class="intro-lyric-dim">Air mengalir sampai jauh, akhirnya ke laut</div>
                </div>
                <h2 class="site-intro-heading">Streaming Musik Gratis &amp; Lirik Sinkron</h2>
                <p class="site-intro-sub">Pemutar musik layar penuh ala iPod dengan lirik yang otomatis mengikuti vokal lagu.</p>
            </div>

            <!-- Scene 4: Skins & Ready to Enter -->
            <div class="site-intro-scene" data-intro-scene="3">
                <span class="site-intro-eyebrow">03 • TEMA &amp; PENGALAMAN INTERAKTIF</span>
                <div class="site-intro-skins" aria-hidden="true">
                    <span class="intro-skin-pill" style="background: linear-gradient(135deg, #0ea5e9, #10b981);">Frutiger Aero</span>
                    <span class="intro-skin-pill" style="background: linear-gradient(135deg, #272a34, #16a34a);">Winamp Classic</span>
                    <span class="intro-skin-pill" style="background: linear-gradient(135deg, #cbd5e1, #1d4ed8);">Winamp Silver</span>
                    <span class="intro-skin-pill" style="background: linear-gradient(135deg, #18181b, #dc2626);">Cinema Film</span>
                    <span class="intro-skin-pill" style="background: linear-gradient(135deg, #06090e, #059669);">Hantu Indonesia</span>
                </div>
                <h2 class="site-intro-heading">Pilih Skin Favoritmu, Mulai Menjelajah</h2>
                <p class="site-intro-sub">Ganti suasana tampilan kapan saja langsung dari bilah atas.</p>
            </div>
        </div>

        <!-- Bottom CTA & Countdown -->
        <div class="site-intro-footer">
            <button type="button" id="enterHomeBtn" class="site-intro-enter-btn">
                <span>Masuk ke Beranda</span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </button>
            <div id="introCountdownText" class="site-intro-countdown">Preview otomatis selesai dalam 12d</div>
        </div>
    </div>
</div>

<div class="container home-dashboard">
    <!-- Streamax Quick Search Bar -->
    <div class="streamax-search-bar">
        <form method="GET" action="{{ route('movies.index') }}" class="streamax-search-form" role="search" aria-label="Pencarian cepat film">
            <label for="homeQuickSearch" class="sr-only">Cari film, sutradara, atau lokasi</label>
            <span class="streamax-search-icon" aria-hidden="true">
                <x-icon name="search" :size="17" />
            </span>
            <input id="homeQuickSearch" type="search" name="q" class="streamax-search-input" placeholder="Cari film, wayang, sutradara, atau lokasi Tegal...">
            <button type="submit" class="streamax-search-submit">Cari</button>
        </form>
        <button type="button" id="replayIntroBtn" class="streamax-music-pill" title="Putar ulang preview trailer website">
            <span>🎬</span>
            <span>Preview</span>
        </button>
        <a href="{{ route('music.index') }}" class="streamax-music-pill" title="Jelajahi katalog musik">
            <x-icon name="music" :size="15" />
            <span>Nada Pantura</span>
        </a>
    </div>

    <!-- Hero Banner (Streamax Cinematic Marquee) -->
    @if($featuredMovie)
    <section class="hero-banner" style="background-image: url('{{ $featuredMovie->banner_url }}');">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <div class="hero-meta-row">
                <span class="badge {{ $featuredMovie->access_badge['class'] }}">
                    {{ $featuredMovie->access_badge['label'] }}
                </span>
                <div class="hero-meta-list">
                    <span>{{ $featuredMovie->release_year }}</span>
                    <span class="meta-dot">•</span>
                    <span>{{ $featuredMovie->duration_string }}</span>
                    @if($featuredMovie->location_tag)
                        <span class="meta-dot">•</span>
                        <span>{{ $featuredMovie->location_tag }}</span>
                    @endif
                    <span class="meta-dot">•</span>
                    <span class="meta-rating">★ {{ $featuredMovie->rating }}</span>
                </div>
            </div>

            <h1 class="hero-title">{{ $featuredMovie->title }}</h1>
            
            @if($featuredMovie->tagline)
                <p class="hero-tagline">"{{ $featuredMovie->tagline }}"</p>
            @endif

            <div class="hero-actions" style="margin-top: 1.25rem;">
                @php
                    $user = Auth::user();
                    $accessCheck = $user ? $user->canAccessMovie($featuredMovie) : ['allowed' => ($featuredMovie->access_type === 'free')];
                @endphp

                @if($accessCheck['allowed'])
                    <a href="{{ route('movies.watch', $featuredMovie->slug) }}" class="btn btn-primary btn-lg hero-primary-cta">
                        <x-icon name="play" :size="16" />
                        <span>Putar Film</span>
                    </a>
                @elseif($featuredMovie->access_type === 'ticket')
                    <a href="{{ route('movies.show', $featuredMovie->slug) }}" class="btn btn-crimson btn-lg hero-primary-cta">
                        <x-icon name="ticket" :size="17" />
                        <span>Beli Tiket ({{ $featuredMovie->formatted_price }})</span>
                    </a>
                @else
                    <a href="{{ route('subscriptions.index') }}" class="btn btn-primary btn-lg hero-primary-cta">
                        <x-icon name="crown" :size="17" />
                        <span>Akses VIP Sebayu</span>
                    </a>
                @endif

                <div class="hero-actions-secondary">
                    @if($featuredMovie->trailer_url)
                        <button type="button" class="btn btn-secondary btn-lg" onclick="openTrailerModal('{{ addslashes($featuredMovie->title) }}', '{{ $featuredMovie->trailer_url }}', '{{ route('movies.show', $featuredMovie->slug) }}')">
                            <x-icon name="play-circle" :size="17" />
                            <span>Cuplikan</span>
                        </button>
                    @endif

                    <a href="{{ route('movies.show', $featuredMovie->slug) }}" class="btn btn-secondary btn-lg">
                        Detail
                    </a>
                </div>
            </div>
        </div>
        @if($featuredMovie->poster_url)
            <a href="{{ route('movies.show', $featuredMovie->slug) }}" class="hero-poster-showcase" aria-label="Poster {{ $featuredMovie->title }}">
                <img src="{{ $featuredMovie->poster_url }}" alt="{{ $featuredMovie->title }}">
            </a>
        @endif
    </section>
    @endif

    <section class="home-category-strip" aria-label="Jelajahi kategori film">
        <div class="home-category-heading">
            <span class="eyebrow">PILIHAN KURATOR</span>
            <h2>Jelajahi Kategori</h2>
        </div>
        <div class="home-category-links">
            <a href="{{ route('movies.index') }}" class="home-category-chip is-active">Semua</a>
            @foreach($categories as $category)
                <a href="{{ route('movies.index', ['category' => $category->slug]) }}" class="home-category-chip">
                    {{ $category->name }}
                </a>
            @endforeach
            <a href="{{ route('music.index') }}" class="home-category-chip">Musik</a>
        </div>
    </section>

    <!-- Editorial Platform Fact Strip -->
    <div class="stats-grid editorial-fact-strip">
        <div class="stat-card">
            <div class="stat-icon">
                <x-icon name="film" :size="20" />
            </div>
            <div>
                <div class="stat-value tabular-nums">{{ $trendingMovies->count() }}+ Sinema</div>
                <div class="stat-label">Film &amp; Dokumenter Lokal</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <x-icon name="music" :size="20" />
            </div>
            <div>
                <div class="stat-value tabular-nums">{{ $featuredTracks->count() }}+ Tembang</div>
                <div class="stat-label">Arsip Nada Pantura</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <x-icon name="ticket" :size="20" />
            </div>
            <div>
                <div class="stat-value">Pay-Per-View</div>
                <div class="stat-label">Tiket Bioskop Rakyat</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <x-icon name="crown" :size="20" />
            </div>
            <div>
                <div class="stat-value">Wasgitel VIP</div>
                <div class="stat-label">Akses Seluruh Arsip</div>
            </div>
        </div>
    </div>

    <!-- Section: Galeri Visual Pesona Sinema & Budaya Tegal -->
    <section class="section">
        <div class="section-header">
            <div>
                <div class="section-kicker section-kicker--gold">EKSPLORASI VISUAL</div>
                <h2 class="section-title">Pesona Sinema &amp; Warisan Tegal</h2>
            </div>
            <a href="{{ route('movies.index') }}" class="view-all-link">
                <span>Semua Koleksi</span>
                <x-icon name="arrow-right" :size="15" />
            </a>
        </div>

        <div class="culture-gallery-grid">
            <a href="{{ route('movies.show', 'sintren-tembang-asmara-muarareja') }}" class="culture-gallery-card">
                <img src="/images/poster-sintren.jpg" alt="Sintren Muarareja" loading="lazy" decoding="async">
                <div class="culture-gallery-overlay">
                    <span class="culture-gallery-tag">Seni Mistis Pesisir</span>
                    <h3 class="culture-gallery-title">Sintren Muarareja</h3>
                </div>
            </a>
            <a href="{{ route('movies.show', 'ki-enthus-susmono-dalang-gila-pesisir') }}" class="culture-gallery-card">
                <img src="/images/poster-enthus.jpg" alt="Wayang Ki Enthus" loading="lazy" decoding="async">
                <div class="culture-gallery-overlay">
                    <span class="culture-gallery-tag">Dalang Maestro</span>
                    <h3 class="culture-gallery-title">Wayang Ki Enthus</h3>
                </div>
            </a>
            <a href="{{ route('movies.show', 'misteri-cerobong-pabrik-gula-jatibarang-1891') }}" class="culture-gallery-card">
                <img src="/images/poster-jatibarang.jpg" alt="Pabrik Gula Jatibarang" loading="lazy" decoding="async">
                <div class="culture-gallery-overlay">
                    <span class="culture-gallery-tag">Warisan Industri 1891</span>
                    <h3 class="culture-gallery-title">PG Jatibarang</h3>
                </div>
            </a>
            <a href="{{ route('movies.show', 'warteg-empire-invasi-rasa-pantura') }}" class="culture-gallery-card">
                <img src="/images/poster-warteg.jpg" alt="Warteg Empire" loading="lazy" decoding="async">
                <div class="culture-gallery-overlay">
                    <span class="culture-gallery-tag">Komedi Kuliner</span>
                    <h3 class="culture-gallery-title">Warteg Empire</h3>
                </div>
            </a>
            <a href="{{ route('movies.show', 'jodoh-segelas-teh-poci-wasgitel') }}" class="culture-gallery-card">
                <img src="/images/poster-tehpoci.jpg" alt="Teh Poci Wasgitel" loading="lazy" decoding="async">
                <div class="culture-gallery-overlay">
                    <span class="culture-gallery-tag">Tradisi Moci</span>
                    <h3 class="culture-gallery-title">Teh Poci Wasgitel</h3>
                </div>
            </a>
        </div>
    </section>

    <!-- Section 1: Film Bioskop Rakyat (Sistem Tiket Premiere) -->
    <section class="section">
        <div class="section-header">
            <div>
                <div class="section-kicker section-kicker--crimson">PREMIERE EKSKLUSIF</div>
                <h2 class="section-title">Bioskop Rakyat &amp; Tiket Premiere</h2>
            </div>
            <a href="{{ route('movies.index', ['access' => 'ticket']) }}" class="view-all-link">
                <span>Daftar Tiket Film</span>
                <x-icon name="arrow-right" :size="15" />
            </a>
        </div>

        <div class="grid-movies">
            @foreach($ticketMovies as $index => $movie)
                <div class="movie-card">
                    <div class="movie-poster-wrap" data-trailer="{{ $movie->trailer_url }}">
                        <img loading="lazy" decoding="async" src="{{ $movie->poster_url }}" alt="{{ $movie->title }}" class="movie-poster">
                        <a href="{{ route('movies.show', $movie->slug) }}" class="movie-poster-link" aria-label="Buka detail {{ $movie->title }}"></a>
                        <div class="movie-video-badge"><span class="video-pulse-dot"></span><span>Cuplikan</span></div>
                        <div class="movie-rank-badge tabular-nums">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="movie-badge-top movie-badge-top--after-rank">
                            <span class="badge badge-ticket tabular-nums">{{ $movie->formatted_price }}</span>
                        </div>
                        <div class="movie-rating tabular-nums">
                            <x-icon name="star" :size="12" />
                            <span>{{ $movie->rating }}</span>
                        </div>
                        <div class="movie-card-overlay"></div>
                        
                        <!-- Hover Video & Play Actions -->
                        <div class="movie-card-hover-actions">
                            <a href="{{ route('movies.show', $movie->slug) }}" class="btn-card-action btn-card-play">
                                <x-icon name="play" :size="14" />
                                <span>Putar</span>
                            </a>
                            @if($movie->trailer_url)
                                <button type="button" class="btn-card-action btn-card-trailer" onclick="openTrailerModal('{{ addslashes($movie->title) }}', '{{ $movie->trailer_url }}', '{{ route('movies.show', $movie->slug) }}')">
                                    <x-icon name="play-circle" :size="14" />
                                    <span>Cuplikan</span>
                                </button>
                            @endif
                        </div>
                    </div>
                    <div class="movie-info">
                        <a href="{{ route('movies.show', $movie->slug) }}">
                            <h3 class="movie-title">{{ $movie->title }}</h3>
                        </a>
                        <div class="movie-meta">
                            <span class="tabular-nums">{{ $movie->release_year }}</span>
                            <span>&bull;</span>
                            <span class="tabular-nums">{{ $movie->duration_string }}</span>
                            <span>&bull;</span>
                            <span>{{ $movie->category->name }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Section 2: Nada Tegalan (Editorial Audio Showcase) -->
    <section class="section neu-panel music-showcase-panel">
        <div class="section-header" style="margin-bottom: 1.25rem;">
            <div>
                <div class="section-kicker section-kicker--gold">ARSIP AUDIO TRADISI</div>
                <h2 class="section-title">Nada Tradisi &amp; Tembang Pantura</h2>
            </div>
            <a href="{{ route('music.index') }}" class="btn btn-secondary btn-sm">
                <span>Buka Katalog Musik</span>
                <x-icon name="arrow-right" :size="14" />
            </a>
        </div>

        <div class="grid-tracks">
            @foreach($featuredTracks as $track)
                <div class="track-card" data-track-id="{{ $track->id }}" onclick="window.playTrackById({{ $track->id }})" role="button" tabindex="0" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();window.playTrackById({{ $track->id }});}">
                    <div class="track-cover-wrap" data-open-now-playing="{{ $track->id }}" title="Buka tampilan penuh album">
                        <img loading="lazy" decoding="async" src="{{ $track->cover_url }}" alt="{{ $track->title }}" class="track-cover">
                        <div class="track-play-hover" aria-hidden="true">
                            <x-icon name="play" :size="16" />
                        </div>
                    </div>
                    <div class="track-card-info">
                        <div class="track-card-title">{{ $track->title }}</div>
                        <div class="track-card-artist">
                            {{ $track->artist }}@if($track->genre) &bull; <span class="track-genre-label">{{ $track->genre }}</span>@endif
                        </div>
                    </div>
                    <div class="track-card-right">
                        @if($track->access_type === 'vip')
                            <span class="badge badge-vip">VIP</span>
                        @else
                            <span class="badge badge-free">GRATIS</span>
                        @endif
                        <span class="track-card-duration tabular-nums">{{ $track->duration_string }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Section 3: Film Langganan VIP Sebayu & Koleksi Wayang Cepak -->
    <section class="section">
        <div class="section-header">
            <div>
                <div class="section-kicker section-kicker--gold">AKSES WASGITEL VIP</div>
                <h2 class="section-title">Arsip Wayang &amp; Sejarah Pantura</h2>
            </div>
            <a href="{{ route('movies.index', ['access' => 'vip']) }}" class="view-all-link">
                <span>Lihat Koleksi VIP</span>
                <x-icon name="arrow-right" :size="15" />
            </a>
        </div>

        <div class="grid-movies">
            @foreach($vipMovies as $movie)
                <div class="movie-card">
                    <div class="movie-poster-wrap" data-trailer="{{ $movie->trailer_url }}">
                        <img loading="lazy" decoding="async" src="{{ $movie->poster_url }}" alt="{{ $movie->title }}" class="movie-poster">
                        <a href="{{ route('movies.show', $movie->slug) }}" class="movie-poster-link" aria-label="Buka detail {{ $movie->title }}"></a>
                        <div class="movie-video-badge"><span class="video-pulse-dot"></span><span>Cuplikan</span></div>
                        <div class="movie-badge-top">
                            <span class="badge badge-vip">VIP SEBAYU</span>
                        </div>
                        <div class="movie-rating tabular-nums">
                            <x-icon name="star" :size="12" />
                            <span>{{ $movie->rating }}</span>
                        </div>
                        <div class="movie-card-overlay"></div>
                        
                        <!-- Hover Video & Play Actions -->
                        <div class="movie-card-hover-actions">
                            <a href="{{ route('movies.show', $movie->slug) }}" class="btn-card-action btn-card-play">
                                <x-icon name="play" :size="14" />
                                <span>Putar</span>
                            </a>
                            @if($movie->trailer_url)
                                <button type="button" class="btn-card-action btn-card-trailer" onclick="openTrailerModal('{{ addslashes($movie->title) }}', '{{ $movie->trailer_url }}', '{{ route('movies.show', $movie->slug) }}')">
                                    <x-icon name="play-circle" :size="14" />
                                    <span>Cuplikan</span>
                                </button>
                            @endif
                        </div>
                    </div>
                    <div class="movie-info">
                        <a href="{{ route('movies.show', $movie->slug) }}">
                            <h3 class="movie-title">{{ $movie->title }}</h3>
                        </a>
                        <div class="movie-meta">
                            <span class="tabular-nums">{{ $movie->release_year }}</span>
                            <span>&bull;</span>
                            <span class="tabular-nums">{{ $movie->duration_string }}</span>
                            <span>&bull;</span>
                            <span>{{ $movie->category->name }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Section 4: Film Komedi & Tontonan Bebas -->
    <section class="section">
        <div class="section-header">
            <div>
                <div class="section-kicker section-kicker--emerald">BEBAS NONTON</div>
                <h2 class="section-title">Koleksi Komedi &amp; Cerita Rakyat</h2>
            </div>
            <a href="{{ route('movies.index', ['access' => 'free']) }}" class="view-all-link">
                <span>Semua Film Bebas</span>
                <x-icon name="arrow-right" :size="15" />
            </a>
        </div>

        <div class="grid-movies">
            @foreach($freeMovies as $movie)
                <div class="movie-card">
                    <div class="movie-poster-wrap" data-trailer="{{ $movie->trailer_url }}">
                        <img loading="lazy" decoding="async" src="{{ $movie->poster_url }}" alt="{{ $movie->title }}" class="movie-poster">
                        <a href="{{ route('movies.show', $movie->slug) }}" class="movie-poster-link" aria-label="Buka detail {{ $movie->title }}"></a>
                        <div class="movie-video-badge"><span class="video-pulse-dot"></span><span>Cuplikan</span></div>
                        <div class="movie-badge-top">
                            <span class="badge badge-free">GRATIS</span>
                        </div>
                        <div class="movie-rating tabular-nums">
                            <x-icon name="star" :size="12" />
                            <span>{{ $movie->rating }}</span>
                        </div>
                        <div class="movie-card-overlay"></div>
                        
                        <!-- Hover Video & Play Actions -->
                        <div class="movie-card-hover-actions">
                            <a href="{{ route('movies.watch', $movie->slug) }}" class="btn-card-action btn-card-play">
                                <x-icon name="play" :size="14" />
                                <span>Putar</span>
                            </a>
                            @if($movie->trailer_url)
                                <button type="button" class="btn-card-action btn-card-trailer" onclick="openTrailerModal('{{ addslashes($movie->title) }}', '{{ $movie->trailer_url }}', '{{ route('movies.show', $movie->slug) }}')">
                                    <x-icon name="play-circle" :size="14" />
                                    <span>Cuplikan</span>
                                </button>
                            @endif
                        </div>
                    </div>
                    <div class="movie-info">
                        <a href="{{ route('movies.show', $movie->slug) }}">
                            <h3 class="movie-title">{{ $movie->title }}</h3>
                        </a>
                        <div class="movie-meta">
                            <span class="tabular-nums">{{ $movie->release_year }}</span>
                            <span>&bull;</span>
                            <span class="tabular-nums">{{ $movie->duration_string }}</span>
                            <span>&bull;</span>
                            <span>{{ $movie->category->name }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Banner Ajakan Langganan VIP (Cinematic Visual Backdrop) -->
    <section class="vip-cinematic-banner" style="background-image: url('/images/banner-vip.jpg');">
        <div class="vip-cinematic-overlay"></div>
        <div class="vip-cinematic-content">
            <span class="badge badge-vip" style="margin-bottom: 0.9rem; font-size: 0.72rem; padding: 4px 10px; display: inline-flex; align-items: center; gap: 0.35rem;">
                <x-icon name="crown" :size="13" />
                <span>WASGITEL VIP PASS</span>
            </span>
            <h2 class="vip-banner-heading">
                Pelestarian Sinema &amp; Budaya Tegal
            </h2>
            <p class="vip-banner-copy">
                Akses tanpa batas seluruh arsip wayang cepak langka, rekaman Ki Enthus Susmono, dan tembang Pantura kualitas HD.
            </p>
            <div style="display: flex; gap: 0.85rem; flex-wrap: wrap;">
                <a href="{{ route('subscriptions.index') }}" class="btn btn-primary btn-lg">
                    Mulai VIP (Rp 29.000/bln)
                </a>
                <a href="{{ route('movies.index') }}" class="btn btn-secondary btn-lg vip-banner-secondary-btn">
                    Jelajahi Koleksi
                </a>
            </div>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const audio = window.SinemaAudio;
        if (!audio) {
            return;
        }

        const dearGodSrc = '/audio/dear-god-avenged-sevenfold.mp3';
        const bottomPlayer = document.getElementById('bottomPlayer');
        const playerInner = bottomPlayer?.querySelector('.player-inner');
        const playIcon = document.getElementById('playerPlayIcon');
        const titleEl = document.getElementById('playerTitle');
        const artistEl = document.getElementById('playerArtist');
        const thumbImg = document.getElementById('playerThumb');

        const setDearGodUI = (isPlaying) => {
            if (bottomPlayer) {
                bottomPlayer.classList.remove('is-hidden');
                bottomPlayer.classList.toggle('is-playing', isPlaying);
            }
            if (playerInner) {
                playerInner.classList.remove('is-hidden');
            }
            if (titleEl) {
                titleEl.textContent = 'Dear God';
            }
            if (artistEl) {
                artistEl.textContent = 'Avenged Sevenfold';
            }
            if (thumbImg) {
                thumbImg.src = 'https://i.ytimg.com/vi/vXeirwIW5N0/hqdefault.jpg';
            }
            if (playIcon) {
                playIcon.innerHTML = isPlaying ? '&#10074;&#10074;' : '&#9654;';
            }
        };

        // Respect User Control & Freedom (WCAG 1.4.2): cue track paused in bottom player without forced autoplay or floating overlays
        if (audio.paused && (!audio.currentSrc || !audio.currentSrc.includes('dear-god-avenged-sevenfold.mp3'))) {
            audio.src = dearGodSrc;
            audio.loop = true;
            audio.autoplay = false;
            audio.playsInline = true;
            audio.volume = audio.volume || 0.75;
            audio.muted = false;
            setDearGodUI(false);
        }
    });

    // First-Visit Website Sneak Peek Trailer Engine
    (() => {
        const INTRO_KEY = 'sinema_tegal_intro_seen';
        const SCENE_MS = 3200;
        const overlay = document.getElementById('siteIntroTrailer');
        const bgVideo = document.getElementById('introBgVideo');
        const scenes = Array.from(document.querySelectorAll('[data-intro-scene]'));
        const segments = Array.from(document.querySelectorAll('[data-intro-jump]'));
        const enterBtn = document.getElementById('enterHomeBtn');
        const skipBtn = document.getElementById('skipIntroBtn');
        const muteBtn = document.getElementById('introMuteBtn');
        const replayBtn = document.getElementById('replayIntroBtn');
        const countdownEl = document.getElementById('introCountdownText');

        if (!overlay || !scenes.length) return;

        // Mount directly on <body> so no parent stacking context clips fullscreen intro
        if (overlay.parentElement !== document.body) {
            document.body.appendChild(overlay);
        }

        let currentScene = 0;
        let sceneTimer = null;
        let countdownTimer = null;
        let remainingSec = Math.ceil((scenes.length * SCENE_MS) / 1000);

        function renderScene(index) {
            currentScene = Math.max(0, Math.min(scenes.length - 1, index));
            scenes.forEach((el, i) => el.classList.toggle('is-active', i === currentScene));
            segments.forEach((seg, i) => {
                seg.classList.toggle('is-done', i < currentScene);
                seg.classList.toggle('is-active', i === currentScene);
                const fill = seg.querySelector('.site-intro-seg-fill');
                if (fill) {
                    fill.style.animation = 'none';
                    void fill.offsetWidth;
                    if (i === currentScene) {
                        fill.style.animation = `introSegFill ${SCENE_MS}ms linear forwards`;
                    }
                }
            });
            remainingSec = Math.max(1, Math.ceil(((scenes.length - currentScene) * SCENE_MS) / 1000));
            if (countdownEl) countdownEl.textContent = `Otomatis masuk beranda dalam ${remainingSec}d`;
        }

        function stopTimers() {
            if (sceneTimer) { clearTimeout(sceneTimer); sceneTimer = null; }
            if (countdownTimer) { clearInterval(countdownTimer); countdownTimer = null; }
        }

        function scheduleNext() {
            stopTimers();
            countdownTimer = setInterval(() => {
                remainingSec = Math.max(0, remainingSec - 1);
                if (countdownEl) {
                    countdownEl.textContent = remainingSec > 0
                        ? `Otomatis masuk beranda dalam ${remainingSec}d`
                        : 'Membuka Beranda...';
                }
            }, 1000);

            sceneTimer = setTimeout(() => {
                if (currentScene < scenes.length - 1) {
                    renderScene(currentScene + 1);
                    scheduleNext();
                } else {
                    closeIntro();
                }
            }, SCENE_MS);
        }

        function openIntro() {
            document.body.classList.add('is-intro-open');
            overlay.classList.add('is-open');
            overlay.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            renderScene(0);
            scheduleNext();
            if (bgVideo) {
                bgVideo.currentTime = 0;
                bgVideo.play().catch(() => {});
            }
        }

        function closeIntro() {
            stopTimers();
            try { sessionStorage.setItem(INTRO_KEY, '1'); } catch (e) {}
            overlay.classList.remove('is-open');
            overlay.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('is-intro-open');
            document.body.style.overflow = '';
            if (bgVideo) {
                bgVideo.pause();
            }
        }

        enterBtn?.addEventListener('click', closeIntro);
        skipBtn?.addEventListener('click', closeIntro);
        replayBtn?.addEventListener('click', openIntro);

        muteBtn?.addEventListener('click', () => {
            if (!bgVideo) return;
            bgVideo.muted = !bgVideo.muted;
            muteBtn.textContent = bgVideo.muted ? '🔇 Suara' : '🔊 Suara';
        });

        segments.forEach((seg) => {
            seg.addEventListener('click', () => {
                const idx = Number(seg.dataset.introJump || 0);
                renderScene(idx);
                scheduleNext();
            });
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && overlay.classList.contains('is-open')) {
                closeIntro();
            }
        });

        const params = new URLSearchParams(window.location.search);
        const forceIntro = params.get('intro') === '1';
        let alreadySeen = false;
        try { alreadySeen = sessionStorage.getItem(INTRO_KEY) === '1'; } catch (e) {}
        const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (forceIntro || (!alreadySeen && !prefersReducedMotion)) {
            openIntro();
        }
    })();
</script>
@endsection
