<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk menambahkan kolom deleted_at ke tabel books.
     */
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (!Schema::hasColumn('books', 'deleted_at')) {
                $table->softDeletes()->after('summary');
            }
        });
    }

    /**
     * Rollback (hapus kolom deleted_at jika di-rollback).
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (Schema::hasColumn('books', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};
