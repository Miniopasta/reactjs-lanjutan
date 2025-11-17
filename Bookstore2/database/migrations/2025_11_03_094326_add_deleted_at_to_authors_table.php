<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk menambahkan kolom deleted_at ke tabel authors.
     */
    public function up(): void
    {
        Schema::table('authors', function (Blueprint $table) {
            // Tambahkan kolom deleted_at jika belum ada
            if (!Schema::hasColumn('authors', 'deleted_at')) {
                $table->softDeletes()->after('bio'); // kolom deleted_at setelah bio
            }
        });
    }

    /**
     * Rollback (hapus kolom deleted_at jika di-rollback).
     */
    public function down(): void
    {
        Schema::table('authors', function (Blueprint $table) {
            // Hapus kolom deleted_at jika ada
            if (Schema::hasColumn('authors', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};
