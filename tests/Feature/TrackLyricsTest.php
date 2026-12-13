<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Track;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TrackLyricsTest extends TestCase
{
    use RefreshDatabase;

    public function test_lyrics_endpoint_returns_built_in_javanese_lyrics_and_caches_in_db(): void
    {
        $category = Category::create(['name' => 'Musik Jawa', 'slug' => 'musik-jawa', 'type' => 'music']);
        $track = Track::create([
            'category_id' => $category->id,
            'title' => 'Bengawan Solo',
            'slug' => 'bengawan-solo-niken-salindry',
            'artist' => 'Niken Salindry',
            'album' => 'Musik Jawa',
            'release_year' => 2026,
            'duration_seconds' => 276,
            'access_type' => 'free',
            'audio_url' => '/audio/musik-jawa/bengawan-solo-niken-salindry.mp3',
            'cover_url' => '/images/covers/bengawan-solo-niken-salindry.jpg',
            'lyrics' => null,
        ]);

        $response = $this->getJson(route('api.tracks.lyrics', $track->id));

        $response->assertOk()
            ->assertJsonPath('id', $track->id)
            ->assertJsonPath('title', 'Bengawan Solo');
        $this->assertStringContainsString('Bengawan Solo', (string) $response->json('lyrics'));
        $this->assertNotNull($track->fresh()->lyrics);

        $this->getJson(route('player.tracks.lyrics', $track->id))
            ->assertOk()
            ->assertJsonPath('id', $track->id)
            ->assertJsonPath('title', 'Bengawan Solo');
    }

    public function test_lyrics_endpoint_fetches_remote_lrclib_lyrics_when_missing(): void
    {
        Http::fake([
            'https://lrclib.net/api/search*' => Http::response([
                [
                    'plainLyrics' => "A lonely road, crossed another cold state line\nMiles away from those I love",
                    'syncedLyrics' => "[00:10.50] A lonely road, crossed another cold state line\n[00:16.20] Miles away from those I love",
                ],
            ], 200),
        ]);

        $category = Category::create(['name' => 'Rock', 'slug' => 'rock', 'type' => 'music']);
        $track = Track::create([
            'category_id' => $category->id,
            'title' => 'Dear God',
            'slug' => 'dear-god-avenged-sevenfold',
            'artist' => 'Avenged Sevenfold',
            'album' => 'Musik Jawa',
            'release_year' => 2026,
            'duration_seconds' => 393,
            'access_type' => 'free',
            'audio_url' => '/audio/dear-god-avenged-sevenfold.mp3',
            'cover_url' => '/images/logo-icon.svg',
            'lyrics' => null,
        ]);

        $response = $this->getJson(route('api.tracks.lyrics', $track->id));

        $response->assertOk();
        $this->assertStringContainsString('lonely road', (string) $response->json('lyrics'));
        $this->assertStringContainsString('[00:10.50]', (string) $response->json('synced_lyrics'));
        $this->assertStringContainsString('lonely road', (string) $track->fresh()->lyrics);
    }

    public function test_admin_store_and_update_track_auto_fetches_lyrics_when_blank(): void
    {
        Http::fake([
            'https://lrclib.net/api/search*' => Http::response([
                [
                    'plainLyrics' => "Summertime, and the livin's easy\nBradley's on the microphone with Ras MG",
                ],
            ], 200),
        ]);

        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Musik Jawa', 'slug' => 'musik-jawa', 'type' => 'music']);

        $this->actingAs($admin)->post(route('admin.tracks.store'), [
            'title' => "Doin' Time",
            'category_id' => $category->id,
            'artist' => 'Lana Del Rey',
            'album' => 'Musik Jawa',
            'genre' => 'Indie',
            'release_year' => 2019,
            'duration_seconds' => 265,
            'access_type' => 'free',
            'audio_url' => '/audio/musik-jawa/doin-time-lana-del-rey.mp3',
            'cover_url' => '/images/logo-icon.svg',
            'lyrics' => '',
        ])->assertRedirect();

        $track = Track::where('title', "Doin' Time")->firstOrFail();
        $this->assertStringContainsString('Summertime', (string) $track->lyrics);

        // Clear lyrics and update track -> should auto-fetch again
        $this->actingAs($admin)->put(route('admin.tracks.update', $track->id), [
            'title' => "Doin' Time",
            'category_id' => $category->id,
            'artist' => 'Lana Del Rey',
            'album' => 'Musik Jawa',
            'genre' => 'Indie',
            'release_year' => 2019,
            'duration_seconds' => 265,
            'access_type' => 'free',
            'audio_url' => '/audio/musik-jawa/doin-time-lana-del-rey.mp3',
            'cover_url' => '/images/logo-icon.svg',
            'lyrics' => '',
        ])->assertRedirect();

        $this->assertStringContainsString('Summertime', (string) $track->fresh()->lyrics);
    }
}
