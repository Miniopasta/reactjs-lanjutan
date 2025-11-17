<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Genre;

class GenreSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk tabel genres.
     *
     * Seeder ini akan membuat genre default jika belum ada di database.
     */
    public function run(): void
    {
        $genres = [
            'Fantasy',
            'Mystery',
            'Thriller',
            'Romance',
            'Science Fiction',
        ];

        foreach ($genres as $name) {
            Genre::firstOrCreate(
                ['name' => $name], // Cek jika sudah ada
                ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
