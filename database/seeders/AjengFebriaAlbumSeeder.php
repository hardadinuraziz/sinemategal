<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsYoutubeAlbum;
use Illuminate\Database\Seeder;

class AjengFebriaAlbumSeeder extends Seeder
{
    use SeedsYoutubeAlbum;

    public function run(): void
    {
        $this->seedYoutubeAlbum(
            albumTitle: 'Cover Ajeng Febria',
            slugPrefix: 'cover-ajeng-febria',
            genre: 'Dangdut / Campursari',
            playlistDescription: 'Kumpulan lagu cover pilihan Ajeng Febria.',
            songs: [
                ['id' => 'UclLu3ikuqI', 'title' => 'Negoro Angin', 'artist' => 'Ajeng Febria'],
                ['id' => 'QY1yLnapeT0', 'title' => 'Mutiara', 'artist' => 'Ajeng Febria'],
                ['id' => '5R2pFB5IfgI', 'title' => 'Mimpi Manis', 'artist' => 'Ajeng Febria'],
                ['id' => '1WeCPL58Ijg', 'title' => 'Angel 2', 'artist' => 'Ajeng Febria'],
                ['id' => 'pq2VXNMrjHo', 'title' => 'Lilakne Lungamu', 'artist' => 'Ajeng Febria'],
                ['id' => 'TP3wKTlDKck', 'title' => 'Pamit Rabi', 'artist' => 'LAVORA feat. Ajeng Febria'],
                ['id' => 'kckz4dHQpDQ', 'title' => 'Sayang', 'artist' => 'Ajeng Febria'],
                ['id' => 'W0-uo0CnIJA', 'title' => 'Emang Dasar', 'artist' => 'Ajeng Febria'],
            ],
            playlistCover: 'https://i.ytimg.com/vi/UclLu3ikuqI/hqdefault.jpg',
        );
    }
}
