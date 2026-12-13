<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Playlist;
use App\Models\Track;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MusicController extends Controller
{
    public function index(Request $request)
    {
        $query = Track::with('category');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('artist', 'like', "%{$q}%")
                    ->orWhere('album', 'like', "%{$q}%")
                    ->orWhere('genre', 'like', "%{$q}%");
            });
        }

        if ($request->filled('access')) {
            $query->where('access_type', $request->access);
        }

        $tracks = $query->orderBy('plays_count', 'desc')->get();
        $playlists = Playlist::with('tracks')->get();
        $categories = Category::whereIn('type', ['music', 'both'])->get();

        return view('music.index', compact('tracks', 'playlists', 'categories'));
    }

    public function show($slug)
    {
        $track = Track::with('category')->where('slug', $slug)->firstOrFail();
        $relatedTracks = Track::where('id', '!=', $track->id)->take(5)->get();
        $accessCheck = ['allowed' => true, 'reason' => 'free'];

        return view('music.show', compact('track', 'relatedTracks', 'accessCheck'));
    }

    public function playTrack($id)
    {
        $track = Track::findOrFail($id);

        $track->increment('plays_count');

        return response()->json([
            'allowed' => true,
            'track' => [
                'id' => $track->id,
                'title' => $track->title,
                'artist' => $track->artist,
                'album' => $track->album,
                'cover_url' => $track->cover_url,
                'audio_url' => $track->audio_url,
                'duration_seconds' => $track->duration_seconds,
                'duration_string' => $track->duration_string,
                'access_type' => 'free',
                'lyrics' => $this->resolveLyrics($track, fetchRemote: false),
            ],
        ]);
    }

    public function getLyrics(int $id): JsonResponse
    {
        $track = Track::findOrFail($id);
        $plain = $track->lyrics;
        $synced = null;

        if (filled($plain) && preg_match('/\[\d{1,2}:\d{2}/', $plain)) {
            $synced = $plain;
            $plain = trim((string) preg_replace('/^\[[^\]]+\]\s*/m', '', $plain));
        }

        if (blank($plain)) {
            $builtIn = self::traditionalLyricsBySlug($track->slug);
            if ($builtIn !== null) {
                $plain = $builtIn;
                $track->forceFill(['lyrics' => $builtIn])->save();
            }
        }

        if ($synced === null) {
            $remote = self::fetchRemoteLyricsBundle($track->title, $track->artist);
            if (! empty($remote['synced'])) {
                $synced = $remote['synced'];
            }
            if (blank($plain) && ! empty($remote['plain'])) {
                $plain = $remote['plain'];
            }
            if (blank($track->lyrics) && filled($synced ?: $plain)) {
                $track->forceFill(['lyrics' => $synced ?: $plain])->save();
            }
        }

        return response()->json([
            'id' => $track->id,
            'title' => $track->title,
            'artist' => $track->artist,
            'lyrics' => $plain,
            'synced_lyrics' => $synced,
        ]);
    }

    protected function resolveLyrics(Track $track, bool $fetchRemote = false): ?string
    {
        if (filled($track->lyrics)) {
            return $track->lyrics;
        }

        $builtIn = self::traditionalLyricsBySlug($track->slug);
        if ($builtIn !== null) {
            $track->forceFill(['lyrics' => $builtIn])->save();

            return $builtIn;
        }

        if (! $fetchRemote) {
            return null;
        }

        $fetched = self::fetchLyricsForMetadata($track->title, $track->artist, $track->slug);
        if ($fetched !== null) {
            $track->forceFill(['lyrics' => $fetched])->save();
        }

        return $fetched;
    }

    public static function fetchLyricsForMetadata(string $title, string $artist, ?string $slug = null): ?string
    {
        if ($slug !== null) {
            $builtIn = self::traditionalLyricsBySlug($slug);
            if ($builtIn !== null) {
                return $builtIn;
            }
        }

        $bundle = self::fetchRemoteLyricsBundle($title, $artist);

        return $bundle['synced'] ?? $bundle['plain'] ?? null;
    }

    /**
     * @return array{plain: ?string, synced: ?string}
     */
    public static function fetchRemoteLyricsBundle(string $title, string $artist): array
    {
        $cleanTitle = trim((string) preg_replace('/\s*\([^)]*\)/', '', $title));
        $queries = array_values(array_unique(array_filter([
            trim($title.' '.$artist),
            trim($cleanTitle.' '.$artist),
            $cleanTitle,
        ])));

        $foundPlain = null;
        $foundSynced = null;

        foreach ($queries as $q) {
            try {
                $response = Http::timeout(5)
                    ->withHeaders(['User-Agent' => 'SinemaTegal/1.0 (https://sinemategal-steel.vercel.app)'])
                    ->acceptJson()
                    ->get('https://lrclib.net/api/search', ['q' => $q]);

                if ($response->successful()) {
                    $items = $response->json();
                    if (is_array($items)) {
                        foreach ($items as $item) {
                            $synced = trim((string) ($item['syncedLyrics'] ?? ''));
                            $plain = trim((string) ($item['plainLyrics'] ?? ''));

                            if ($synced !== '' && $foundSynced === null) {
                                $foundSynced = $synced;
                            }
                            if ($plain !== '' && $foundPlain === null) {
                                $foundPlain = $plain;
                            } elseif ($synced !== '' && $foundPlain === null) {
                                $foundPlain = trim((string) preg_replace('/^\[[^\]]+\]\s*/m', '', $synced));
                            }

                            if ($foundSynced !== null && $foundPlain !== null) {
                                return ['plain' => $foundPlain, 'synced' => $foundSynced];
                            }
                        }
                    }
                }
            } catch (\Throwable) {
                // Try next query/provider
            }
        }

        if ($foundPlain !== null || $foundSynced !== null) {
            return ['plain' => $foundPlain, 'synced' => $foundSynced];
        }

        try {
            $ovh = Http::timeout(5)
                ->acceptJson()
                ->get('https://api.lyrics.ovh/v1/'.rawurlencode($artist).'/'.rawurlencode($cleanTitle ?: $title));

            if ($ovh->successful()) {
                $ovhLyrics = trim((string) ($ovh->json('lyrics') ?? ''));
                if ($ovhLyrics !== '') {
                    return ['plain' => $ovhLyrics, 'synced' => null];
                }
            }
        } catch (\Throwable) {
            // Gracefully ignore remote lookup failures
        }

        return ['plain' => null, 'synced' => null];
    }

    public static function traditionalLyricsBySlug(string $slug): ?string
    {
        return [
            'gundul-pacul' => "Gundul-gundul pacul-cul, gembelengan\nNyunggi-nyunggi wakul-kul, gembelengan\nWakul ngglimpang segane dadi sak latar\nWakul ngglimpang segane dadi sak latar\n\n[Makna]\nTembang dolanan Jawa karya Sunan Kalijaga tentang kerendahan hati seorang pemimpin agar tidak sombong (gembelengan) saat mengemban amanah rakyat (wakul).",
            'lir-ilir' => "Lir-ilir, lir-ilir\nTandure wus sumilir\nTak ijo royo-royo\nTak sengguh temanten anyar\n\nCah angon, cah angon\nPenekna blimbing kuwi\nLunyu-lunyu penekna\nKanggo mbasuh dodotira\n\nDodotira, dodotira\nKumitir bedhah ing pinggir\nDondomana, jlumatana\nKanggo seba mengko sore\n\nMumpung padhang rembulane\nMumpung jembar kalangane\nYo suraka, surak hiyo!",
            'cublak-cublak-suweng' => "Cublak-cublak suweng\nSuwenge ting gelenter\nMambu ketundhung gudel\nPak empo lera-lere\nSapa ngguyu ndhelikake\n\nSir, sir pong dhele kopong\nSir, sir pong dhele kopong",
            'suwe-ora-jamu' => "Suwe ora jamu\nJamu godhong tela\nSuwe ora ketemu\nKetemu pisan gawe gela\n\nSuwe ora jamu\nJamu godhong meniran\nWis suwe ora ketemu\nKetemu pisan dadi pikiran",
            'menthok-menthok' => "Menthok, menthok, tak kandhani\nMung rupamu angisin-isini\nMbok ya aja ngetok ana kandhang wae\nEnak-enak ngorok ora nyambut gawe\n\nMenthok, menthok, mung lakumu\nMegal-megol gawe guyu",
            'bengawan-solo-niken-salindry' => "Bengawan Solo\nRiwayatmu ini\nSedari dulu jadi\nPerhatian insani\n\nMusim kemarau\nTak seberapa airmu\nDi musim hujan air\nMeluap sampai jauh\n\nMata airmu dari Solo\nTerkurung gunung seribu\nAir mengalir sampai jauh\nAkhirnya ke laut\n\nItu perahu\nRiwayatnya dulu\nKaum pedagang selalu\nNaik itu perahu\n\n(Cipt. Gesang Martohartono)",
            'yen-ing-tawang-ono-lintang-niken-salindry' => "Yen ing tawang ana lintang, cah ayu\nAku ngenteni tekamu\nMarang mega ing angkasa, nimas\nSun takokke pawartamu\n\nJanji-janji aku eling, cah ayu\nSumedhot rasaning ati\nLintang-lintang ngiwi-iwi, nimas\nTresnaku sundhul wiyati\n\nDek semana janjimu disekseni\nMega kartika kairing rasa tresna asih\nYen ing tawang ana lintang, cah ayu\nRungokna tangising ati\nBinarung swaraning ratri, nimas\nNgenteni mbulan ndadari\n\n(Cipt. Anjar Any)",
        ][$slug] ?? null;
    }

    public function getPlaylistData($id)
    {
        $playlist = Playlist::with('tracks')->findOrFail($id);

        return response()->json([
            'playlist' => $playlist,
            'tracks' => $playlist->tracks->map(function ($track) {
                return [
                    'id' => $track->id,
                    'title' => $track->title,
                    'artist' => $track->artist,
                    'album' => $track->album,
                    'cover_url' => $track->cover_url,
                    'audio_url' => $track->audio_url,
                    'duration_seconds' => $track->duration_seconds,
                    'duration_string' => $track->duration_string,
                    'access_type' => $track->access_type,
                    'lyrics' => $track->lyrics,
                ];
            }),
        ]);
    }
}
