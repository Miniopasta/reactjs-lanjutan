<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom 'role' ke tabel users jika belum ada.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // ✅ Cek dulu apakah kolom 'role' sudah ada
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')
                      ->default('user')     // nilai default = user
                      ->after('email');     // letakkan setelah kolom email
            }
        });
    }

    /**
     * Hapus kolom 'role' (rollback)
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
        });
    }
};
