<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    /**
     * Kolom yang bisa diisi secara mass-assignment.
     */
    protected $fillable = [
        'order_id',
        'book_id',
        'quantity',
        'price',
    ];

    /**
     * Konversi otomatis tipe data.
     */
    protected $casts = [
        'quantity' => 'integer',
        'price'    => 'integer',
    ];

    /**
     * Relasi ke tabel Order (setiap item milik satu pesanan).
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Relasi ke tabel Book (setiap item merujuk satu buku).
     */
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Akses custom: total harga item (price × quantity).
     */
    public function getTotalAttribute(): int
    {
        return $this->price * $this->quantity;
    }
}
