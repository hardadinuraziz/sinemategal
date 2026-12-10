<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsYoutubeAlbum;
use Illuminate\Database\Seeder;

class PopularAlbumSeeder extends Seeder
{
    use SeedsYoutubeAlbum;

    public function run(): void
    {
        $this->seedYoutubeAlbum(
            albumTitle: 'Lagu Populer',
            slugPrefix: 'lagu-populer',
            genre: 'Populer',
            playlistDescription: 'Kumpulan lagu populer pilihan.',
            songs: [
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
            ],
            playlistCover: 'https://i.ytimg.com/vi/a4O-abCXsfA/hqdefault.jpg',
        );
    }
}
