<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * 🌱 Jalankan semua seeder aplikasi Bookstore.
     *
     * Urutan eksekusi sangat penting:
     * 1️⃣ UserSeeder   → Membuat akun admin & user default.
     * 2️⃣ GenreSeeder  → Genre harus dibuat sebelum buku.
     * 3️⃣ AuthorSeeder → Author harus dibuat sebelum buku.
     * 4️⃣ BookSeeder   → Buku membutuhkan genre & author.
     */
    public function run(): void
    {
        $this->command->info('🚀 Memulai proses seeding database Bookstore...');

        $this->call([
            UserSeeder::class,    // 👤 Akun admin & user default
            GenreSeeder::class,   // 🎭 Daftar genre dasar
            AuthorSeeder::class,  // ✍️ Daftar penulis
            BookSeeder::class,    // 📚 Koleksi buku
        ]);

        $this->command->info('✅ Semua seeder berhasil dijalankan tanpa error!');
        $this->command->newLine();
        $this->command->info('📦 Database siap digunakan.');
    }
}
