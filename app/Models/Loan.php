<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'nama_peminjam',
        'nim_kontak',
        'tgl_pinjam',
        'tenggat_kembali',
        'tgl_dikembalikan',
        'status',
    ];

    protected $casts = [
        'tgl_pinjam' => 'date',
        'tenggat_kembali' => 'date',
        'tgl_dikembalikan' => 'date',
    ];

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
}