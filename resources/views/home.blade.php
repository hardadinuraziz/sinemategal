@extends('layouts.app')

@section('title', 'Beranda - Sinema Tegal Streaming & Nada Tegalan')

@section('content')
<div class="container home-dashboard">
    <!-- Hero Banner (Cinematic Visual Marquee) -->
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

            <div class="hero-actions" style="margin-top: 1.35rem;">
                @php
                    $user = Auth::user();
                    $accessCheck = $user ? $user->canAccessMovie($featuredMovie) : ['allowed' => ($featuredMovie->access_type === 'free')];
                @endphp

                @if($accessCheck['allowed'])
                    <a href="{{ route('movies.watch', $featuredMovie->slug) }}" class="btn btn-primary btn-lg">
                        <x-icon name="play" :size="16" />
                        <span>Putar Film</span>
                    </a>
                @elseif($featuredMovie->access_type === 'ticket')
                    <a href="{{ route('movies.show', $featuredMovie->slug) }}" class="btn btn-crimson btn-lg">
                        <x-icon name="ticket" :size="17" />
                        <span>Beli Tiket ({{ $featuredMovie->formatted_price }})</span>
                    </a>
                @else
                    <a href="{{ route('subscriptions.index') }}" class="btn btn-primary btn-lg">
                        <x-icon name="crown" :size="17" />
                        <span>Akses VIP Sebayu</span>
                    </a>
                @endif

                @if($featuredMovie->trailer_url)
                    <button type="button" class="btn btn-secondary btn-lg" onclick="openTrailerModal('{{ addslashes($featuredMovie->title) }}', '{{ $featuredMovie->trailer_url }}', '{{ route('movies.show', $featuredMovie->slug) }}')">
                        <x-icon name="play-circle" :size="18" />
                        <span>Tonton Cuplikan</span>
                    </button>
                @endif

                <a href="{{ route('movies.show', $featuredMovie->slug) }}" class="btn btn-secondary btn-lg">
                    Detail Sinema
                </a>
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
                    <div class="track-cover-wrap">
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
                thumbImg.src = '/images/logo-icon.svg';
            }
            if (playIcon) {
                playIcon.innerHTML = isPlaying ? '&#10074;&#10074;' : '&#9654;';
            }
        };

        const removeUnlockPill = () => {
            document.getElementById('dearGodUnlockBtn')?.remove();
        };

        const startDearGod = () => {
            if (!audio.currentSrc || !audio.currentSrc.includes('dear-god-avenged-sevenfold.mp3')) {
                audio.src = dearGodSrc;
            }
            audio.muted = false;
            audio.play().then(() => {
                setDearGodUI(true);
                removeUnlockPill();
            }).catch(() => {
                if (typeof window.showSinemaToast === 'function') {
                    window.showSinemaToast('Audio belum dapat diputar otomatis oleh browser.');
                }
            });
        };

        const showOptInPill = () => {
            if (document.getElementById('dearGodUnlockBtn')) {
                return;
            }
            try {
                if (sessionStorage.getItem('sinema_dismiss_deargod_pill') === '1') {
                    return;
                }
            } catch (e) {}

            const wrapper = document.createElement('div');
            wrapper.id = 'dearGodUnlockBtn';
            wrapper.className = 'audio-unlock-group';
            wrapper.setAttribute('role', 'region');
            wrapper.setAttribute('aria-label', 'Kontrol musik latar');

            const playBtn = document.createElement('button');
            playBtn.type = 'button';
            playBtn.className = 'btn btn-primary audio-unlock-pill';
            playBtn.innerHTML = '<svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg><span>Putar: Dear God</span>';
            playBtn.addEventListener('click', startDearGod);

            const closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.className = 'audio-unlock-dismiss';
            closeBtn.setAttribute('aria-label', 'Tutup saran putar Dear God');
            closeBtn.textContent = '✕';
            closeBtn.addEventListener('click', () => {
                try {
                    sessionStorage.setItem('sinema_dismiss_deargod_pill', '1');
                } catch (e) {}
                removeUnlockPill();
            });

            wrapper.appendChild(playBtn);
            wrapper.appendChild(closeBtn);
            document.body.appendChild(wrapper);
        };

        // Respect User Control & Freedom (WCAG 1.4.2): cue track paused without forced autoplay
        if (audio.paused && (!audio.currentSrc || !audio.currentSrc.includes('dear-god-avenged-sevenfold.mp3'))) {
            audio.src = dearGodSrc;
            audio.loop = true;
            audio.autoplay = false;
            audio.playsInline = true;
            audio.volume = audio.volume || 0.75;
            audio.muted = false;
            setDearGodUI(false);
            showOptInPill();
        }

        audio.addEventListener('play', removeUnlockPill);
    });
</script>
@endsection
