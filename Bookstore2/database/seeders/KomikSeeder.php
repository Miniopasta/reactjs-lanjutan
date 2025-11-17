<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Author;
use App\Models\Genre;

class KomikSeeder extends Seeder
{
    public function run()
    {
        // Pastikan genre dan author sudah ada
        $genre = Genre::firstOrCreate(['name' => 'Komik'], ['description' => 'Genre Komik']);
        $author = Author::firstOrCreate(['name' => 'Shonen Author'], ['email'=>'shonen@example.com','birthdate'=>'1990-01-01','nationality'=>'Japan','website'=>'','bio'=>'']);

        $books = [
            ['title' => 'One Piece', 'price' => 120000, 'comic_type' => 'komik', 'summary'=>'Luffy mencari One Piece','publisher'=>'Shueisha','year'=>1997],
            ['title' => 'Naruto', 'price' => 110000, 'comic_type' => 'komik', 'summary'=>'Perjalanan ninja Naruto','publisher'=>'Shueisha','year'=>1999],
            ['title' => 'Dragon Ball', 'price' => 130000, 'comic_type' => 'komik', 'summary'=>'Pertarungan Goku','publisher'=>'Shueisha','year'=>1984],
            ['title' => 'Attack on Titan', 'price' => 140000, 'comic_type' => 'komik', 'summary'=>'Manusia melawan Titan','publisher'=>'Kodansha','year'=>2009],
            ['title' => 'Death Note', 'price' => 125000, 'comic_type' => 'komik', 'summary'=>'Notebook kematian','publisher'=>'Shueisha','year'=>2003],
            ['title' => 'My Hero Academia', 'price' => 135000, 'comic_type' => 'komik', 'summary'=>'Deku menjadi pahlawan','publisher'=>'Shueisha','year'=>2014],
            ['title' => 'Bleach', 'price' => 120000, 'comic_type' => 'komik', 'summary'=>'Kehidupan Soul Reaper','publisher'=>'Shueisha','year'=>2001],
            ['title' => 'Tokyo Revengers', 'price' => 115000, 'comic_type' => 'komik', 'summary'=>'Perjalanan waktu gangster','publisher'=>'Kodansha','year'=>2017],
            ['title' => 'Demon Slayer', 'price' => 130000, 'comic_type' => 'komik', 'summary'=>'Tanjiro vs iblis','publisher'=>'Shueisha','year'=>2016],
            ['title' => 'Black Clover', 'price' => 110000, 'comic_type' => 'komik', 'summary'=>'Asta jadi penyihir terkuat','publisher'=>'Shueisha','year'=>2015],
        ];

        foreach ($books as $b) {
            Book::create(array_merge($b, [
                'author_id' => $author->id,
                'genre_id'  => $genre->id,
            ]));
        }
    }
}
