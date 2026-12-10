<?php

namespace Database\Seeders\Concerns;

use App\Models\Category;
use App\Models\Playlist;
use App\Models\Track;
use App\Models\User;

trait SeedsYoutubeAlbum
{
    /**
     * Seed a YouTube-backed album playlist and its ordered tracks.
     *
     * @param  array<int, array{id: string, title: string, artist: string}>  $songs
     */
    protected function seedYoutubeAlbum(
        string $albumTitle,
        string $slugPrefix,
        string $genre,
        string $playlistDescription,
        array $songs,
        string $playlistCover = '/images/album-lakalaka.jpg',
    ): void {
        $category = Category::where('type', 'music')->first()
            ?? Category::where('type', 'both')->first();
        $owner = User::where('role', 'admin')->first() ?? User::first();

        if (! $category || ! $owner) {
            return;
        }

        $tracks = [];
        foreach ($songs as $song) {
            $tracks[] = Track::updateOrCreate(
                ['slug' => $slugPrefix.'-'.strtolower($song['id'])],
                [
                    'category_id' => $category->id,
                    'title' => $song['title'],
                    'artist' => $song['artist'],
                    'album' => $albumTitle,
                    'release_year' => 2026,
                    'duration_seconds' => 210,
                    'access_type' => 'free',
                    'audio_url' => 'https://www.youtube.com/embed/'.$song['id'],
                    'cover_url' => 'https://i.ytimg.com/vi/'.$song['id'].'/hqdefault.jpg',
                    'genre' => $genre,
                    'description' => 'Video YouTube Music: https://music.youtube.com/watch?v='.$song['id'],
                    'lyrics' => null,
                    'featured' => false,
                ]
            );
        }

        $playlist = Playlist::updateOrCreate(
            ['title' => $albumTitle],
            [
                'user_id' => $owner->id,
                'description' => $playlistDescription,
                'cover_url' => $playlistCover,
                'is_public' => true,
            ]
        );

        $playlist->tracks()->sync(collect($tracks)->mapWithKeys(
            fn (Track $track, int $index): array => [$track->id => ['order' => $index + 1]]
        )->all());
    }
}
