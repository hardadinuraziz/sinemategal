<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Playlist;
use App\Models\Track;
use App\Models\User;
use Illuminate\Database\Seeder;

class PopularAlbumSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::where('type', 'music')->first()
            ?? Category::where('type', 'both')->first();
        $owner = User::where('role', 'admin')->first() ?? User::first();

        if (! $category || ! $owner) {
            return;
        }

        $songs = [
            ['id' => 'DeCO1sct6GI', 'title' => 'Mbak Billie', 'artist' => '6sentani'],
            ['id' => '_SG7UbKEZt8', 'title' => 'NACKAL (Mama Papa Larang)', 'artist' => 'Naufal Syachreza'],
            ['id' => 'a4O-abCXsfA', 'title' => 'Timeless', 'artist' => 'The Weeknd'],
            ['id' => 'psuGCpXaDMU', 'title' => 'Side To Side', 'artist' => 'Ariana Grande'],
            ['id' => 'J5URQ5dmFQ0', 'title' => 'hate that i made you love me', 'artist' => 'Ariana Grande'],
            ['id' => 'fdrjPRnTYC0', 'title' => 'You Right', 'artist' => 'Doja Cat'],
            ['id' => 'Q6978DnF8C4', 'title' => 'FREAKED OUT', 'artist' => 'Fat Papi & prodshushy'],
            ['id' => 'CTFtOOh47oo', 'title' => 'Unforgettable ft. Swae Lee', 'artist' => 'French Montana'],
            ['id' => 'Mx92lTYxrJQ', 'title' => 'One Of The Girls', 'artist' => 'The Weeknd, JENNIE, Lily-Rose Depp'],
            ['id' => '3_g2un5M350', 'title' => 'Starboy', 'artist' => 'The Weeknd'],
            ['id' => 't4DyuBtNFrc', 'title' => 'Confident', 'artist' => 'Justin Bieber'],
            ['id' => '5DF9aRuiOZo', 'title' => 'Animals', 'artist' => 'Maroon 5'],
        ];

        $tracks = [];
        foreach ($songs as $song) {
            $tracks[] = Track::updateOrCreate(
                ['slug' => 'lagu-populer-'.strtolower($song['id'])],
                [
                    'category_id' => $category->id,
                    'title' => $song['title'],
                    'artist' => $song['artist'],
                    'album' => 'Lagu Populer',
                    'release_year' => 2026,
                    'duration_seconds' => 210,
                    'access_type' => 'free',
                    'audio_url' => 'https://www.youtube.com/embed/'.$song['id'],
                    'cover_url' => 'https://i.ytimg.com/vi/'.$song['id'].'/hqdefault.jpg',
                    'genre' => 'Populer',
                    'description' => 'Video YouTube Music: https://music.youtube.com/watch?v='.$song['id'],
                    'lyrics' => null,
                    'featured' => false,
                ]
            );
        }

        $playlist = Playlist::updateOrCreate(
            ['title' => 'Lagu Populer'],
            [
                'user_id' => $owner->id,
                'description' => 'Kumpulan lagu populer pilihan.',
                'cover_url' => '/images/album-lakalaka.jpg',
                'is_public' => true,
            ]
        );

        $playlist->tracks()->sync(collect($tracks)->mapWithKeys(
            fn (Track $track, int $index): array => [$track->id => ['order' => $index + 1]]
        )->all());
    }
}
