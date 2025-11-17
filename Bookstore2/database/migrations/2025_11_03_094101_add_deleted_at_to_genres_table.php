<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk menambahkan kolom deleted_at ke tabel genres.
     */
    public function up(): void
    {
        Schema::table('genres', function (Blueprint $table) {
            // Tambahkan kolom deleted_at untuk mendukung SoftDeletes
            if (!Schema::hasColumn('genres', 'deleted_at')) {
                $table->softDeletes()->after('name'); // tambahkan setelah kolom name
            }
        });
    }

    /**
     * Rollback (hapus kolom deleted_at jika di-rollback).
     */
    public function down(): void
    {
        Schema::table('genres', function (Blueprint $table) {
            if (Schema::hasColumn('genres', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};
