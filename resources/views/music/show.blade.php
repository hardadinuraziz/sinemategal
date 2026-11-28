@extends('layouts.app')

@section('title', $track->title . ' - Lirik & Nada Tegalan')

@section('content')
<div class="container" style="padding-top: 2rem;">
    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" style="font-size: 0.85rem; color: var(--text-dim); margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
        <a href="{{ route('home') }}" style="color: var(--text-muted);">Beranda</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('music.index') }}" style="color: var(--text-muted);">Nada Tegalan</a>
        <span aria-hidden="true">/</span>
        <span style="color: var(--gold-500); font-weight: 600;">{{ $track->title }}</span>
    </nav>

    <!-- Track Header Card -->
    <div style="background: var(--bg-surface); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 2.25rem; margin-bottom: 2.5rem; display: flex; align-items: center; gap: 2.25rem; flex-wrap: wrap;">
        <div style="width: 196px; height: 196px; border-radius: 14px; overflow: hidden; box-shadow: var(--shadow-lg); flex-shrink: 0; border: 1px solid var(--border-strong);">
            <img loading="lazy" decoding="async" src="{{ $track->cover_url }}" alt="{{ $track->title }}" style="width: 100%; height: 100%; object-fit: cover;">
        </div>

        <div style="flex: 1; min-width: 260px;">
            <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.65rem; flex-wrap: wrap;">
                <span class="badge {{ $track->access_badge['class'] }}">
                    {{ $track->access_badge['label'] }}
                </span>
                <span class="hero-tag"><x-icon name="music" :size="13" /> {{ $track->genre ?? 'Tembang Ngapak' }}</span>
                <span class="hero-tag tabular-nums"><x-icon name="clock" :size="13" /> {{ $track->duration_string }}</span>
                <span class="hero-tag tabular-nums"><x-icon name="calendar" :size="13" /> {{ $track->release_year }}</span>
            </div>

            <h1 style="font-size: clamp(1.75rem, 4vw, 2.35rem); color: var(--text-main); font-weight: 800; line-height: 1.2; margin-bottom: 0.45rem;">
                {{ $track->title }}
            </h1>
            <div style="font-size: 1.05rem; color: var(--text-muted); margin-bottom: 1rem;">
                Dinyanyikan dening: <strong style="color: var(--text-main);">{{ $track->artist }}</strong>
                @if($track->album) &bull; Album: {{ $track->album }} @endif
            </div>

            <p style="color: var(--text-body); font-size: 0.95rem; line-height: 1.65; margin-bottom: 1.5rem; max-width: 60ch;">
                {{ $track->description ?? 'Tembang khas Tegalan kanthi cengkok pesisiran kang asri lan ngemu teges filosofi urip.' }}
            </p>

            <div style="display: flex; gap: 0.85rem; align-items: center; flex-wrap: wrap;">
                <button type="button" onclick="window.playTrackById({{ $track->id }})" class="btn btn-primary btn-lg">
                    <x-icon name="play" :size="16" />
                    <span>Putar Lagu Saiki</span>
                </button>
                <a href="{{ route('music.index') }}" class="btn btn-secondary btn-lg">
                    <x-icon name="arrow-left" :size="15" />
                    <span>Daftar Tembang Liyane</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Lyrics & Cultural Meaning Box -->
    <div class="music-detail-grid">
        <!-- Left: Lyrics -->
        <div style="background: var(--bg-surface); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 2.25rem;">
            <h3 style="font-size: 1.25rem; color: var(--text-main); margin-bottom: 1.25rem; border-bottom: 1px solid var(--border-subtle); padding-bottom: 0.75rem; display: flex; align-items: center; gap: 0.55rem;">
                <x-icon name="scroll-text" :size="18" />
                <span>Lirik Asli Dialek Tegal &amp; Maknane</span>
            </h3>

            <div class="lyrics-sheet-box">
                {{ $track->lyrics ?? "Lirik dereng kasedia kanggone tembang kiye." }}
            </div>
        </div>

        <!-- Right: Related Tracks -->
        <div>
            <div style="background: var(--bg-surface); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 1.5rem;">
                <h4 style="font-size: 1.05rem; color: var(--text-main); margin-bottom: 1.15rem; display: flex; align-items: center; gap: 0.5rem;">
                    <x-icon name="music" :size="16" />
                    <span>Rekomendasi Tembang</span>
                </h4>
                <div style="display: flex; flex-direction: column; gap: 0.65rem;">
                    @foreach($relatedTracks as $rel)
                        <div class="related-track-row" onclick="window.playTrackById({{ $rel->id }})" role="button" tabindex="0" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();window.playTrackById({{ $rel->id }});}">
                            <div style="display: flex; align-items: center; gap: 0.75rem; min-width: 0;">
                                <img loading="lazy" decoding="async" src="{{ $rel->cover_url }}" alt="{{ $rel->title }}" style="width: 44px; height: 44px; border-radius: 6px; object-fit: cover; flex-shrink: 0;">
                                <div style="min-width: 0;">
                                    <div style="font-size: 0.88rem; font-weight: 700; color: var(--text-main); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        {{ $rel->title }}
                                    </div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);">
                                        {{ $rel->artist }}
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-primary btn-sm" aria-label="Putar {{ $rel->title }}" style="padding: 0.35rem; width: 32px; height: 32px; border-radius: 50%; flex-shrink: 0;">
                                <x-icon name="play" :size="13" />
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
