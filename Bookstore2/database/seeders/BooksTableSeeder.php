<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Author;
use App\Models\Genre;

class BooksTableSeeder extends Seeder
{
    public function run(): void
    {
        // 🔹 Pastikan genre Komik ada
        $genreKomik = Genre::firstOrCreate(
            ['name' => 'Komik'],
            ['description' => 'Genre khusus untuk manga dan komik Jepang populer.']
        );

        // 🔹 Daftar komik asli (judul, penulis, cover resmi)
        $books = [
            [
                'title' => 'Naruto',
                'author' => 'Masashi Kishimoto',
                'cover' => 'https://upload.wikimedia.org/wikipedia/id/9/94/NarutoCoverTankobon1.jpg'
            ],
            [
                'title' => 'One Piece',
                'author' => 'Eiichiro Oda',
                'cover' => 'https://upload.wikimedia.org/wikipedia/en/6/6f/OnePieceVol61Cover.jpg'
            ],
            [
                'title' => 'Attack on Titan',
                'author' => 'Hajime Isayama',
                'cover' => 'https://upload.wikimedia.org/wikipedia/en/0/0c/Attack_on_Titan_cover.jpg'
            ],
            [
                'title' => 'Demon Slayer',
                'author' => 'Koyoharu Gotouge',
                'cover' => 'https://upload.wikimedia.org/wikipedia/en/7/79/Kimetsu_no_Yaiba_Volume_1_Cover.jpg'
            ],
            [
                'title' => 'Bleach',
                'author' => 'Tite Kubo',
                'cover' => 'https://upload.wikimedia.org/wikipedia/en/7/72/Bleach_cover_01.jpg'
            ],
            [
                'title' => 'Jujutsu Kaisen',
                'author' => 'Gege Akutami',
                'cover' => 'https://upload.wikimedia.org/wikipedia/en/9/9a/Jujutsu_Kaisen_volume_1.jpg'
            ],
            [
                'title' => 'Dragon Ball',
                'author' => 'Akira Toriyama',
                'cover' => 'https://upload.wikimedia.org/wikipedia/en/0/0b/Dragon_Ball_volume_1_cover.jpg'
            ],
            [
                'title' => 'Tokyo Ghoul',
                'author' => 'Sui Ishida',
                'cover' => 'https://upload.wikimedia.org/wikipedia/en/0/0f/Tokyo_Ghoul_volume_1_cover.jpg'
            ],
            [
                'title' => 'Fairy Tail',
                'author' => 'Hiro Mashima',
                'cover' => 'https://upload.wikimedia.org/wikipedia/en/7/7a/FairyTail-Volume_1_Cover.jpg'
            ],
            [
                'title' => 'Death Note',
                'author' => 'Tsugumi Ohba',
                'cover' => 'https://upload.wikimedia.org/wikipedia/en/6/6f/Death_Note_Vol_1.jpg'
            ],
        ];

        // 🔹 Masukkan data ke database
        foreach ($books as $index => $data) {
            // Buat atau ambil penulis
            $author = Author::firstOrCreate(
                ['name' => $data['author']],
                [
                    'email' => strtolower(str_replace(' ', '', $data['author'])) . '@example.com',
                    'birthdate' => '1980-01-01',
                    'nationality' => 'Jepang',
                    'website' => 'https://example.com/' . strtolower(str_replace(' ', '-', $data['author'])),
                    'bio' => "Penulis terkenal asal Jepang bernama {$data['author']}.",
                ]
            );

            // Buat atau perbarui buku
            Book::updateOrCreate(
                ['title' => $data['title']],
                [
                    'author_id'   => $author->id,
                    'genre_id'    => $genreKomik->id,
                    'publisher'   => 'Shueisha',
                    'year'        => 2010 + $index,
                    'price'       => 55000 + ($index * 5000),
                    'comic_type'  => 'komik',
                    'summary'     => "{$data['title']} adalah karya terkenal oleh {$data['author']}.",
                    'cover_image' => $data['cover'],
                ]
            );
        }

        $this->command->info('✅ 10 komik populer berhasil dimasukkan tanpa tulisan “Contoh”.');
    }
}
