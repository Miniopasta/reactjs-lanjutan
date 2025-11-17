<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk menambahkan kolom payment_status
     */
    public function up(): void
    {
        // ✅ Pastikan tabel orders sudah ada dulu
        if (Schema::hasTable('orders') && !Schema::hasColumn('orders', 'payment_status')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->enum('payment_status', ['Belum Bayar', 'Sudah Bayar'])
                      ->default('Belum Bayar')
                      ->after('total_price');
            });
        }
    }

    /**
     * Kembalikan perubahan (rollback)
     */
    public function down(): void
    {
        // ✅ Cek dulu biar tidak error kalau kolom belum ada
        if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'payment_status')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('payment_status');
            });
        }
    }
};
