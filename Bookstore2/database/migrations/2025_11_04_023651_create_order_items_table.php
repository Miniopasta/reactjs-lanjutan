<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk membuat tabel order_items.
     */
    public function up(): void
    {
        // ✅ Cegah error jika tabel sudah ada
        if (!Schema::hasTable('order_items')) {
            Schema::create('order_items', function (Blueprint $table) {
                $table->id();

                // 🔗 Relasi ke tabel orders (1 order → banyak item)
                $table->foreignId('order_id')
                      ->constrained('orders')
                      ->cascadeOnDelete(); // otomatis hapus item jika order dihapus

                // 🔗 Relasi ke tabel books (setiap item mengacu ke 1 buku)
                $table->foreignId('book_id')
                      ->constrained('books')
                      ->restrictOnDelete(); // cegah penghapusan buku jika masih ada di pesanan

                // 📦 Data item pesanan
                $table->integer('quantity')->default(1);          // jumlah buku
                $table->unsignedBigInteger('price')->default(0);  // harga per buku

                // 🕓 Timestamps
                $table->timestamps();
            });
        }
    }

    /**
     * Rollback migrasi.
     */
    public function down(): void
    {
        // ✅ Hapus hanya jika tabel benar-benar ada
        if (Schema::hasTable('order_items')) {
            Schema::dropIfExists('order_items');
        }
    }
};
