<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk membuat tabel orders.
     */
    public function up(): void
    {
        // 🧾 Buat tabel orders (tabel utama pesanan)
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // 📇 Data pelanggan
            $table->string('customer_name');                       // Nama pelanggan
            $table->string('customer_email')->nullable();          // Email pelanggan

            // 💰 Informasi transaksi
            $table->unsignedBigInteger('total_price')->default(0); // Total harga semua item
            $table->string('status')->default('pending');          // pending | paid | completed | canceled

            // 🕓 Timestamps
            $table->timestamps();
        });
    }

    /**
     * Rollback migrasi (hapus tabel orders).
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
