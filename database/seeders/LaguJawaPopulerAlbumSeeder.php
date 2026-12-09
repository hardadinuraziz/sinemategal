<?php

namespace Database\Seeders;

use Database\Seeders\Concerns\SeedsYoutubeAlbum;
use Illuminate\Database\Seeder;

class LaguJawaPopulerAlbumSeeder extends Seeder
{
    use SeedsYoutubeAlbum;

    public function run(): void
    {
        $this->seedYoutubeAlbum(
            albumTitle: 'Lagu Jawa Populer',
            slugPrefix: 'lagu-jawa-populer',
            genre: 'Pop Jawa / Koplo',
            playlistDescription: 'Kumpulan lagu Jawa populer pilihan dari musisi Jawa & Pantura.',
            songs: [
                ['id' => 'muorcVCNOG0', 'title' => 'Ojo Dibandingke', 'artist' => 'Denny Caknan feat. Abah Lala'],
                ['id' => 'wIo9gS0EKhE', 'title' => 'Rungkad', 'artist' => 'Happy Asmara'],
                ['id' => '-sX3FWi_YfQ', 'title' => 'Sanes', 'artist' => 'Guyon Waton X Denny Caknan'],
                ['id' => 'ULjo8qDRd_0', 'title' => 'Dumes', 'artist' => 'Suliyana'],
                ['id' => 'g9uLzcCOT20', 'title' => 'Full Senyum Sayang', 'artist' => 'Evan Loss'],
                ['id' => 'URE3xNjgg5Q', 'title' => 'Kartonyono Medot Janji', 'artist' => 'Denny Caknan'],
                ['id' => 'T4ctP37UWiI', 'title' => 'Sayang', 'artist' => 'Nella Kharisma'],
                ['id' => '_I876NfSNf0', 'title' => 'Kelingan Mantan', 'artist' => 'NDX AKA'],
                ['id' => 'rf0p9yQlazk', 'title' => 'Mendung Tanpo Udan', 'artist' => 'NdarBoy Genk'],
                ['id' => 'cSWu3vqTstM', 'title' => 'Loss Dol', 'artist' => 'Denny Caknan'],
                ['id' => 'SZYLrPGNAnA', 'title' => 'Dalan Liyane', 'artist' => 'Guyon Waton'],
                ['id' => 'ZznuIB6sQro', 'title' => 'Wegah Kelangan', 'artist' => 'Intan Rahma'],
                ['id' => 'WxLk54-ce2o', 'title' => 'Lamunan', 'artist' => 'Esa Risty ft Wahyu F Giri'],
                ['id' => '8h5AJhmKwB0', 'title' => 'Kalah', 'artist' => 'Aftershine'],
                ['id' => 'F-JmHnz0_xk', 'title' => 'Dadi Siji', 'artist' => 'Woro Widowati'],
            ],
            playlistCover: 'https://i.ytimg.com/vi/muorcVCNOG0/hqdefault.jpg',
        );
    }
}
