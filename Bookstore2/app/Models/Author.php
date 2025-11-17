<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Author extends Model
{
    use HasFactory, SoftDeletes; // ✅ aktifkan SoftDeletes

    /**
     * Kolom yang bisa diisi (mass assignment).
     */
    protected $fillable = [
        'name',
        'email',
        'birthdate',
        'nationality',
        'website',
        'bio',
    ];

    /**
     * Kolom tanggal (termasuk deleted_at untuk soft delete).
     */
    protected $dates = [
        'birthdate',
        'deleted_at', // ✅ kolom tambahan untuk soft delete
    ];

    /**
     * Relasi ke tabel books.
     * Satu Author bisa punya banyak Book.
     */
    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }

    /**
     * Scope opsional untuk pencarian Author.
     */
    public function scopeSearch($query, ?string $keyword)
    {
        if (!empty($keyword)) {
            return $query->where('name', 'like', "%{$keyword}%")
                         ->orWhere('email', 'like', "%{$keyword}%");
        }
        return $query;
    }
}
