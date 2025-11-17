<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Genre extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Kolom yang dapat diisi (mass assignment).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
    ];

    /**
     * Kolom tanggal (otomatis dikenali Eloquent).
     *
     * @var array<int, string>
     */
    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /**
     * Relasi ke model Book.
     * Satu genre memiliki banyak buku.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function books()
    {
        return $this->hasMany(Book::class);
    }

    /**
     * Accessor: Format tanggal dibuat (opsional).
     *
     * Contoh: 03 Nov 2025
     *
     * @return string|null
     */
    public function getFormattedCreatedAtAttribute(): ?string
    {
        return $this->created_at ? $this->created_at->translatedFormat('d M Y') : null;
    }

    /**
     * Scope pencarian (opsional).
     * Bisa dipakai untuk fitur search genre di halaman admin.
     *
     * Contoh penggunaan:
     * Genre::search('fantasy')->get();
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string|null $keyword
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSearch($query, ?string $keyword)
    {
        return !empty($keyword)
            ? $query->where('name', 'like', "%{$keyword}%")
            : $query;
    }
}
