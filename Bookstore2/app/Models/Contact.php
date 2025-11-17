<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    /**
     * 🧩 Kolom yang boleh diisi secara mass-assignment.
     */
    protected $fillable = [
        'name',
        'email',
        'message',
    ];

    /**
     * 🕒 Urutan default data (terbaru dulu).
     */
    protected $attributes = [
        // Default attribute bisa ditambah nanti kalau perlu
    ];

    /**
     * 🔍 Scope untuk pencarian pesan berdasarkan nama/email.
     * Contoh: Contact::search('john')->get();
     */
    public function scopeSearch($query, $keyword)
    {
        return $query->where('name', 'like', "%{$keyword}%")
                     ->orWhere('email', 'like', "%{$keyword}%")
                     ->orWhere('message', 'like', "%{$keyword}%");
    }

    /**
     * 🕒 Format tanggal created_at agar mudah dibaca di view.
     */
    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('d M Y, H:i');
    }
}
