<?php

namespace Database\Seeders;

use App\Models\Track;
use Database\Seeders\Concerns\SeedsYoutubeAlbum;
use Illuminate\Database\Seeder;

class AjengFebriaAlbumSeeder extends Seeder
{
    use SeedsYoutubeAlbum;

    public function run(): void
    {
        $songs = [
            ['id' => 'Bt_NcCkodfs', 'title' => 'Negoro Angin', 'artist' => 'Ajeng Febria'],
            ['id' => 'P0SU5CO-QgA', 'title' => 'Mutiara', 'artist' => 'Ajeng Febria'],
            ['id' => 'BM8AfCoOoC4', 'title' => 'Mimpi Manis', 'artist' => 'Ajeng Febria'],
            ['id' => '3Ru_FWTi3lY', 'title' => 'Angel 2', 'artist' => 'Ajeng Febria feat. Diva Hani'],
            ['id' => 'pq2VXNMrjHo', 'title' => 'Lilakne Lungamu', 'artist' => 'Ajeng Febria'],
            ['id' => 'R-qKxwFClIU', 'title' => 'Pamit Rabi', 'artist' => 'Ajeng Febria'],
            ['id' => 'kckz4dHQpDQ', 'title' => 'Sayang', 'artist' => 'Ajeng Febria'],
            ['id' => '2Zip9BbzddQ', 'title' => 'Emang Dasar', 'artist' => 'Ajeng Febria'],
        ];

        $this->seedYoutubeAlbum(
            albumTitle: 'Cover Ajeng Febria',
            slugPrefix: 'cover-ajeng-febria',
            genre: 'Dangdut / Campursari',
            playlistDescription: 'Kumpulan lagu cover pilihan Ajeng Febria.',
            songs: $songs,
            playlistCover: 'https://i.ytimg.com/vi/Bt_NcCkodfs/hqdefault.jpg',
        );

        $activeSlugs = array_map(
            static fn (array $song): string => 'cover-ajeng-febria-'.strtolower($song['id']),
            $songs,
        );

        Track::where('album', 'Cover Ajeng Febria')
            ->whereNotIn('slug', $activeSlugs)
            ->delete();
    }
}
