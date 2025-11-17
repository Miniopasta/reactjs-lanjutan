<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    /**
     * Kolom yang dapat diisi secara mass-assignment.
     */
    protected $fillable = [
        'customer_name',
        'customer_email',
        'total_price',
        'status', // Tambahan untuk melacak status pesanan
    ];

    /**
     * Default nilai kolom saat model dibuat.
     */
    protected $attributes = [
        'status' => 'pending', // Nilai default
    ];

    /**
     * Konversi otomatis tipe data kolom tertentu.
     */
    protected $casts = [
        'total_price' => 'integer',
    ];

    /**
     * Relasi: Satu order memiliki banyak order item.
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Scope untuk filter berdasarkan status pesanan.
     * Contoh: Order::status('pending')->get();
     */
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Hitung total item dalam pesanan.
     */
    public function getTotalQuantityAttribute(): int
    {
        return $this->items->sum('quantity');
    }
}
