<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;
use App\Models\Genre;
use App\Models\Book;

class BookstoreSeeder extends Seeder
{
    /**
     * Jalankan seeder utama Bookstore.
     */
    public function run(): void
    {
        // 🔹 Hapus semua data lama dulu
        Book::truncate();
        Author::truncate();
        Genre::truncate();

        // 🔹 Tambahkan beberapa genre
        $genres = [
            ['name' => 'Fiksi', 'description' => 'Cerita fiksi dan novel'],
            ['name' => 'Teknologi', 'description' => 'Buku tentang teknologi dan IT'],
            ['name' => 'Bisnis', 'description' => 'Strategi bisnis dan pengembangan diri'],
        ];
        foreach ($genres as $g) {
            Genre::create($g);
        }

        // 🔹 Tambahkan beberapa author
        $authors = [
            [
                'name' => 'Vilian Shah',
                'email' => 'vilian@example.com',
                'birthdate' => '2000-01-01',
                'nationality' => 'Indonesia',
                'website' => 'https://vilian.dev',
                'bio' => 'Penulis asal Indonesia dengan karya modern.'
            ],
            [
                'name' => 'Andi Setiawan',
                'email' => 'andi@example.com',
                'birthdate' => '1992-03-14',
                'nationality' => 'Indonesia',
                'website' => 'https://andibooks.id',
                'bio' => 'Menulis buku fiksi dan teknologi.'
            ],
            [
                'name' => 'Dewi Larasati',
                'email' => 'dewi@example.com',
                'birthdate' => '1988-09-22',
                'nationality' => 'Indonesia',
                'website' => 'https://dewilaras.id',
                'bio' => 'Pakar motivasi dan pengembangan diri.'
            ],
        ];
        foreach ($authors as $a) {
            Author::create($a);
        }

        // 🔹 Tambahkan buku contoh
        Book::create([
            'title' => 'Belajar Laravel Dasar',
            'author_id' => 2,
            'genre_id' => 2,
            'publisher' => 'Gramedia',
            'year' => 2024,
            'price' => 125000,
            'summary' => 'Panduan lengkap belajar Laravel untuk pemula.',
        ]);

        Book::create([
            'title' => 'Bisnis untuk Anak Muda',
            'author_id' => 3,
            'genre_id' => 3,
            'publisher' => 'Mizan',
            'year' => 2023,
            'price' => 99000,
            'summary' => 'Inspirasi bisnis untuk generasi muda Indonesia.',
        ]);

        Book::create([
            'title' => 'Cinta di Dunia Fiksi',
            'author_id' => 1,
            'genre_id' => 1,
            'publisher' => 'Bentang Pustaka',
            'year' => 2022,
            'price' => 75000,
            'summary' => 'Novel romantis dengan sentuhan teknologi modern.',
        ]);
    }
}
