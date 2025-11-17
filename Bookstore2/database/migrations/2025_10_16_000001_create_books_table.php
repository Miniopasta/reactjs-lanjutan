<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Jalankan migrasi: buat tabel 'books'
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();

            // 📖 Data dasar buku
            $table->string('title');                         // Judul buku
            $table->string('publisher')->nullable();         // Penerbit
            $table->year('year')->nullable();                // Tahun terbit
            $table->integer('pages')->nullable();            // Jumlah halaman
            $table->string('isbn')->unique()->nullable();    // ISBN unik
            $table->text('summary')->nullable();             // Ringkasan / sinopsis

            // 💰 Tambahan untuk sistem Bookstore
            $table->decimal('price', 10, 2)->nullable();     // Harga buku
            $table->string('cover_image')->nullable();       // Gambar sampul buku

            // 🔗 Relasi ke tabel lain
            $table->foreignId('author_id')                   // Relasi ke tabel authors
                  ->constrained('authors')
                  ->cascadeOnDelete();                       // Hapus buku jika author dihapus

            $table->foreignId('genre_id')                    // Relasi ke tabel genres
                  ->nullable()
                  ->constrained('genres')
                  ->nullOnDelete();                          // Kosongkan genre jika genre dihapus

            // 🕓 Kolom waktu
            $table->timestamps();
            $table->softDeletes();                           // Agar bisa hapus sementara
        });
    }

    /**
     * Rollback migrasi: hapus tabel 'books'
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
