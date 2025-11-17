<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Kolom yang bisa diisi (mass assignment)
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'publication_year',
        'genre_id',
        'author_id',
        'price',
        'cover_image',
        'comic_type', // Tambahan: bebas / selain_komik / komik
    ];

    /**
     * Kolom tanggal yang dikelola otomatis
     *
     * @var array<int, string>
     */
    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /**
     * Relasi ke Genre
     * Satu buku hanya memiliki satu genre
     */
    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }

    /**
     * Relasi ke Author
     * Satu buku hanya memiliki satu penulis
     */
    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    /**
     * Accessor untuk format tahun rilis
     */
    public function getYearAttribute(): ?string
    {
        return $this->publication_year
            ? date('Y', strtotime($this->publication_year))
            : null;
    }

    /**
     * Accessor untuk format harga (misal Rp)
     */
    public function getFormattedPriceAttribute(): string
    {
        return $this->price ? 'Rp ' . number_format($this->price, 0, ',', '.') : '-';
    }

    /**
     * Scope untuk mencari buku berdasarkan judul
     */
    public function scopeSearch($query, ?string $keyword)
    {
        if (!empty($keyword)) {
            return $query->where('title', 'like', "%{$keyword}%");
        }
        return $query;
    }

    /**
     * Accessor: Nama genre (jika ada)
     */
    public function getGenreNameAttribute(): string
    {
        return $this->genre ? $this->genre->name : '-';
    }

    /**
     * Accessor: Nama author (jika ada)
     */
    public function getAuthorNameAttribute(): string
    {
        return $this->author ? $this->author->name : '-';
    }

    /**
     * Accessor: Jenis buku
     */
    public function getComicTypeNameAttribute(): string
    {
        return match($this->comic_type) {
            'bebas' => 'Bebas',
            'selain_komik' => 'Selain Komik',
            'komik' => 'Komik',
            default => '-',
        };
    }

    /**
     * Scope untuk filter jenis buku
     */
    public function scopeComicType($query, ?string $type)
    {
        if (!empty($type) && in_array($type, ['bebas', 'selain_komik', 'komik'])) {
            return $query->where('comic_type', $type);
        }
        return $query;
    }
}
