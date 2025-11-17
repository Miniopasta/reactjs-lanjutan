<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom cover_image ke tabel books.
     * Kolom ini menyimpan URL atau path gambar cover buku.
     */
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (!Schema::hasColumn('books', 'cover_image')) {
                $table->string('cover_image')
                    ->nullable()
                    ->after('price')
                    ->comment('URL atau path gambar cover buku');
            }
        });
    }

    /**
     * Hapus kolom cover_image jika rollback.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (Schema::hasColumn('books', 'cover_image')) {
                $table->dropColumn('cover_image');
            }
        });
    }
};
