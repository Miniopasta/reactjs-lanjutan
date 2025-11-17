<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk tabel authors.
     */
    public function run(): void
    {
        $authors = [
            [
                'name' => 'J.K. Rowling',
                'email' => 'jkrowling@example.com',
                'bio' => 'Penulis terkenal dengan seri Harry Potter.',
            ],
            [
                'name' => 'George R.R. Martin',
                'email' => 'grrmartin@example.com',
                'bio' => 'Penulis epik fantasi "A Song of Ice and Fire".',
            ],
            [
                'name' => 'Agatha Christie',
                'email' => 'agatha@example.com',
                'bio' => 'Ratu misteri dengan lebih dari 60 novel detektif.',
            ],
            [
                'name' => 'Stephen King',
                'email' => 'stephenking@example.com',
                'bio' => 'Penulis spesialis horor, fiksi ilmiah, dan fantasi.',
            ],
            [
                'name' => 'Dan Brown',
                'email' => 'danbrown@example.com',
                'bio' => 'Penulis novel thriller seperti The Da Vinci Code.',
            ],
        ];

        foreach ($authors as $data) {
            Author::firstOrCreate(
                ['email' => $data['email']], // Hindari duplikasi berdasarkan email
                array_merge($data, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
