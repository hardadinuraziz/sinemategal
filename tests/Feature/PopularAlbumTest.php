<?php

namespace Tests\Feature;

use App\Models\Playlist;
use Tests\TestCase;

class PopularAlbumTest extends TestCase
{
    public function test_lagu_populer_album_is_seeded_and_rendered_on_music_page(): void
    {
        $playlist = Playlist::with('tracks')->where('title', 'Lagu Populer')->first();

        $this->assertNotNull($playlist);
        $this->assertCount(12, $playlist->tracks);
        $this->assertSame('Mbak Billie', $playlist->tracks->first()->title);
        $this->assertSame('Animals', $playlist->tracks->last()->title);

        $response = $this->get(route('music.index'));

        $response->assertStatus(200);
        $response->assertSee('Lagu Populer');
        $response->assertSee('Mbak Billie');
        $response->assertSee('Timeless');
        $response->assertSee('Animals');
        $response->assertSee('<div class="player-inner">', false);
        $response->assertDontSee('youtubePlayerContainer', false);
        $response->assertDontSee('player-inner is-hidden', false);
    }

    public function test_lagu_populer_playlist_and_track_playback_api_return_youtube_embeds(): void
    {
        $playlist = Playlist::with('tracks')->where('title', 'Lagu Populer')->firstOrFail();

        $playlistResponse = $this->getJson(route('api.playlists.data', $playlist->id));

        $playlistResponse->assertOk()
            ->assertJsonCount(12, 'tracks')
            ->assertJsonPath('playlist.title', 'Lagu Populer')
            ->assertJsonPath('tracks.0.audio_url', 'https://www.youtube.com/embed/DeCO1sct6GI');

        $firstTrack = $playlist->tracks->firstOrFail();
        $playResponse = $this->postJson(route('api.tracks.play', $firstTrack->id));

        $playResponse->assertOk()
            ->assertJsonPath('allowed', true)
            ->assertJsonPath('track.title', 'Mbak Billie')
            ->assertJsonPath('track.audio_url', 'https://www.youtube.com/embed/DeCO1sct6GI');
    }

    public function test_cover_ajeng_febria_album_is_seeded_and_playable(): void
    {
        $playlist = Playlist::with('tracks')->where('title', 'Cover Ajeng Febria')->first();

        $this->assertNotNull($playlist);
        $this->assertCount(8, $playlist->tracks);
        $this->assertSame('Negoro Angin', $playlist->tracks->first()->title);
        $this->assertSame('Emang Dasar', $playlist->tracks->last()->title);

        $response = $this->get(route('music.index'));

        $response->assertStatus(200);
        $response->assertSee('Cover Ajeng Febria');
        $response->assertSee('Negoro Angin');
        $response->assertSee('Pamit Rabi');
        $response->assertSee('Emang Dasar');

        $playlistResponse = $this->getJson(route('api.playlists.data', $playlist->id));

        $playlistResponse->assertOk()
            ->assertJsonCount(8, 'tracks')
            ->assertJsonPath('playlist.title', 'Cover Ajeng Febria')
            ->assertJsonPath('tracks.0.audio_url', 'https://www.youtube.com/embed/Bt_NcCkodfs');

        $firstTrack = $playlist->tracks->firstOrFail();
        $this->postJson(route('api.tracks.play', $firstTrack->id))
            ->assertOk()
            ->assertJsonPath('allowed', true)
            ->assertJsonPath('track.title', 'Negoro Angin')
            ->assertJsonPath('track.audio_url', 'https://www.youtube.com/embed/Bt_NcCkodfs');

        $this->getJson(route('player.playlists.data', $playlist->id))
            ->assertOk()
            ->assertJsonCount(8, 'tracks')
            ->assertJsonPath('playlist.title', 'Cover Ajeng Febria');

        $this->postJson(route('player.tracks.play', $firstTrack->id))
            ->assertOk()
            ->assertJsonPath('allowed', true)
            ->assertJsonPath('track.title', 'Negoro Angin');
    }

    public function test_lagu_jawa_populer_album_is_seeded_and_playable(): void
    {
        $playlist = Playlist::with('tracks')->where('title', 'Lagu Jawa Populer')->first();

        $this->assertNotNull($playlist);
        $this->assertCount(15, $playlist->tracks);
        $this->assertSame('Ojo Dibandingke', $playlist->tracks->first()->title);
        $this->assertSame('Dadi Siji', $playlist->tracks->last()->title);

        $response = $this->get(route('music.index'));

        $response->assertStatus(200);
        $response->assertSee('Lagu Jawa Populer');
        $response->assertSee('Ojo Dibandingke');
        $response->assertSee('Kartonyono Medot Janji');
        $response->assertSee('Dadi Siji');

        $this->getJson(route('player.playlists.data', $playlist->id))
            ->assertOk()
            ->assertJsonCount(15, 'tracks')
            ->assertJsonPath('playlist.title', 'Lagu Jawa Populer')
            ->assertJsonPath('tracks.0.audio_url', 'https://www.youtube.com/embed/muorcVCNOG0');

        $firstTrack = $playlist->tracks->firstOrFail();
        $this->postJson(route('player.tracks.play', $firstTrack->id))
            ->assertOk()
            ->assertJsonPath('allowed', true)
            ->assertJsonPath('track.title', 'Ojo Dibandingke')
            ->assertJsonPath('track.audio_url', 'https://www.youtube.com/embed/muorcVCNOG0');
    }
}
