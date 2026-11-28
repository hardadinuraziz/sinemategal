@extends('layouts.app')

@section('title', 'Nonton: ' . $movie->title . ' - Sinema Tegal')

@section('styles')
<style>
    body.lights-off {
        background-color: #000 !important;
        background-image: none !important;
    }
    body.lights-off .site-navbar,
    body.lights-off .demo-bar,
    body.lights-off footer,
    body.lights-off .cinema-side-panel {
        opacity: 0.1;
        transition: opacity 0.4s ease;
    }
    body.lights-off .site-navbar:hover,
    body.lights-off .cinema-side-panel:hover {
        opacity: 1;
    }
</style>
@endsection

@section('content')
<div class="container" style="padding-top: 1.5rem;">
    <!-- Watch Top Bar -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; flex-wrap: wrap; gap: 0.75rem;">
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <a href="{{ route('movies.show', $movie->slug) }}" class="btn btn-secondary btn-sm">
                ← Profil Film
            </a>
            <h1 style="font-size: 1.4rem; font-weight: 800; color: var(--text-main); margin: 0;">
                {{ $movie->title }}
            </h1>
            <span class="badge {{ $movie->access_badge['class'] }}">
                {{ $movie->access_badge['label'] }}
            </span>
        </div>

        <div style="display: flex; align-items: center; gap: 0.5rem;">
            <button type="button" id="toggleLightsBtn" class="btn btn-secondary btn-sm" aria-pressed="false" title="Matikan atau nyalakan lampu bioskop">
                <x-icon name="moon" :size="15" />
                <span>Mode Bioskop (Peteng)</span>
            </button>
            <a href="{{ route('movies.index') }}" class="btn btn-secondary btn-sm">
                Daftar Film
            </a>
        </div>
    </div>

    <!-- Cinema Layout -->
    <div class="cinema-layout">
        <!-- Main Theater Column -->
        <div class="cinema-main">
            <!-- Video Player (Supports YouTube & Local MP4) -->
            <div class="video-player-container">
                @php
                    $watchYtId = null;
                    if (preg_match('/(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=|watch\?.+&v=))([\w-]{11})/', $movie->video_url ?? '', $ytMatches)) {
                        $watchYtId = $ytMatches[1];
                    }
                @endphp
                @if($watchYtId)
                    <iframe src="https://www.youtube-nocookie.com/embed/{{ $watchYtId }}?autoplay=1&rel=0" 
                            title="Pemutar film {{ $movie->title }}"
                            style="width: 100%; height: 500px; border: none; border-radius: var(--radius-lg); aspect-ratio: 16/9;" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen></iframe>
                @else
                    <video id="cinemaVideo" class="video-element" controls autoplay poster="{{ $movie->banner_url }}" preload="metadata">
                        <source src="{{ $movie->video_url }}" type="video/mp4">
                        Browser sampeyan ora ndhukung tag video HTML5.
                    </video>
                @endif
            </div>

            <!-- Video Info & Culture Notes Card -->
            <div class="cinema-info-card">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.25rem;">
                    <div>
                        <h2 style="font-size: 1.5rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.45rem;">
                            {{ $movie->title }}
                        </h2>
                        <div class="watch-meta-row">
                            <span class="watch-meta-item tabular-nums"><x-icon name="calendar" :size="14" /> {{ $movie->release_year }}</span>
                            <span>&bull;</span>
                            <span class="watch-meta-item tabular-nums"><x-icon name="clock" :size="14" /> {{ $movie->duration_string }}</span>
                            <span>&bull;</span>
                            <span class="watch-meta-item watch-meta-rating tabular-nums"><x-icon name="star" :size="13" /> {{ $movie->rating }} ({{ number_format($movie->views_count) }} ditonton)</span>
                            <span>&bull;</span>
                            <span class="watch-meta-item"><x-icon name="map-pin" :size="14" /> {{ $movie->location_tag ?? 'Tegal Laka-Laka' }}</span>
                        </div>
                    </div>

                    <div style="display: flex; gap: 0.5rem;">
                        <button type="button" id="favoriteMovieBtn" class="btn btn-secondary btn-sm" aria-pressed="false">
                            <x-icon name="heart" :size="15" />
                            <span>Simpen Favorit</span>
                        </button>
                        <button type="button" id="shareMovieBtn" class="btn btn-secondary btn-sm">
                            <x-icon name="share" :size="15" />
                            <span>Bagikna</span>
                        </button>
                    </div>
                </div>

                @if($movie->tagline)
                    <div class="watch-tagline">
                        "{{ $movie->tagline }}"
                    </div>
                @endif

                <p class="watch-synopsis">
                    {{ $movie->synopsis }}
                </p>

                <!-- Cultural Commentary / Catatan Budaya Tegal -->
                <div class="cultural-note-box">
                    <div class="cultural-note-heading">
                        <x-icon name="book-open" :size="16" />
                        <span>Catatan Budaya &amp; Nilai Pesisiran</span>
                    </div>
                    <div class="cultural-note-body">
                        Karya film kiye ngangkat kearifan lokal Tegal kang nyawiji antarane tradisi maritim lan budi pekerti wong cilik. Nggambarake semangat guyub, kejujuran basa ngapak kang blak-blakan nanging kebak tresna asih.
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar / Side Panel (Up Next & Rekomendasi) -->
        <div class="cinema-side-panel">
            <div style="background: var(--bg-surface); border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 1.5rem; box-shadow: var(--shadow-sm);">
                <h3 style="font-size: 1.1rem; font-weight: 800; color: var(--text-main); margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.5rem;">
                    <x-icon name="film" :size="17" />
                    <span>Film Banjure</span>
                </h3>

                <div style="display: flex; flex-direction: column; gap: 0.85rem;">
                    @foreach($relatedMovies as $rel)
                        <a href="{{ route('movies.show', $rel->slug) }}" class="upnext-item">
                            <div style="width: 84px; height: 52px; border-radius: 6px; overflow: hidden; flex-shrink: 0; background: #000;">
                                <img loading="lazy" decoding="async" src="{{ $rel->banner_url }}" alt="{{ $rel->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <div style="flex-grow: 1; min-width: 0;">
                                <div style="font-size: 0.88rem; font-weight: 700; color: var(--text-main); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    {{ $rel->title }}
                                </div>
                                <div style="display: flex; align-items: center; gap: 0.4rem; font-size: 0.75rem; color: var(--text-muted); margin-top: 2px;" class="tabular-nums">
                                    <span>{{ $rel->duration_string }}</span>
                                    <span>&bull;</span>
                                    <span style="color: var(--gold-500); font-weight: 700; display: inline-flex; align-items: center; gap: 2px;"><x-icon name="star" :size="11" /> {{ $rel->rating }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div style="margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1px solid var(--border-subtle);">
                    <a href="{{ route('movies.index') }}" class="btn btn-secondary btn-sm" style="width: 100%;">
                        Jelajahi Kabeh Film
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggleLightsBtn = document.getElementById('toggleLightsBtn');
        const favoriteMovieBtn = document.getElementById('favoriteMovieBtn');
        const shareMovieBtn = document.getElementById('shareMovieBtn');
        let lightsOff = false;

        if (toggleLightsBtn) {
            toggleLightsBtn.addEventListener('click', () => {
                lightsOff = !lightsOff;
                document.body.classList.toggle('lights-off', lightsOff);
                toggleLightsBtn.setAttribute('aria-pressed', lightsOff ? 'true' : 'false');
                const label = toggleLightsBtn.querySelector('span');
                if (label) {
                    label.textContent = lightsOff ? 'Uripna Lampu' : 'Mode Bioskop (Peteng)';
                }
            });
        }

        if (favoriteMovieBtn) {
            favoriteMovieBtn.addEventListener('click', () => {
                const saved = favoriteMovieBtn.getAttribute('aria-pressed') !== 'true';
                favoriteMovieBtn.setAttribute('aria-pressed', saved ? 'true' : 'false');
                const label = favoriteMovieBtn.querySelector('span');
                if (label) {
                    label.textContent = saved ? 'Tersimpen Favorit' : 'Simpen Favorit';
                }
                if (window.showSinemaToast) {
                    window.showSinemaToast(saved ? 'Film disimpen ning Dhaptar Favorit.' : 'Film dibusak saka Dhaptar Favorit.');
                }
            });
        }

        if (shareMovieBtn) {
            shareMovieBtn.addEventListener('click', () => {
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(window.location.href).catch(() => {});
                }
                if (window.showSinemaToast) {
                    window.showSinemaToast('Tautan film kasil disalin.');
                }
            });
        }
    });
</script>
@endsection
