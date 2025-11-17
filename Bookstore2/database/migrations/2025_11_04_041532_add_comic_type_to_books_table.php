<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->enum('comic_type', ['bebas', 'selain_komik', 'komik'])
                  ->default('bebas')
                  ->after('genre_id')
                  ->comment('bebas = semua, selain_komik = non-komik, komik = khusus komik');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn('comic_type');
        });
    }
};
