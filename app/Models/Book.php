<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'Teknologi',
        'Fiksi',
        'Referensi',
        'Sejarah',
        'Bisnis',
        'Sains',
    ];

    protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'kategori',
        'stok',
        'deskripsi',
        'cover',
    ];

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function getCoverUrlAttribute(): ?string
    {
        return $this->cover ? asset('storage/' . $this->cover) : null;
    }

    public function getStatusAttribute(): string
    {
        return $this->stok > 0 ? 'Tersedia' : 'Habis';
    }
}