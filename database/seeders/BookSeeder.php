<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            [
                'judul' => 'Pemrograman Web Modern',
                'penulis' => 'Raka Pratama',
                'penerbit' => 'azka book',
                'tahun_terbit' => 2024,
                'kategori' => 'Teknologi',
                'stok' => 5,
                'deskripsi' => 'Dasar pengembangan aplikasi web dengan PHP dan Laravel.',
                'cover' => null,
            ],
            [
                'judul' => 'Struktur Data & Algoritma',
                'penulis' => 'Nadia Kusuma',
                'penerbit' => 'Andi Publisher',
                'tahun_terbit' => 2023,
                'kategori' => 'Teknologi',
                'stok' => 3,
                'deskripsi' => 'Panduan praktis struktur data untuk kebutuhan kuliah.',
                'cover' => null,
            ],
            [
                'judul' => 'Basis Data Relasional',
                'penulis' => 'Dimas Saputra',
                'penerbit' => 'Erlangga',
                'tahun_terbit' => 2025,
                'kategori' => 'Teknologi',
                'stok' => 4,
                'deskripsi' => 'Perancangan skema, relasi, dan query SQL.',
                'cover' => null,
            ],
        ];

        foreach ($books as $book) {
            Book::firstOrCreate(
                ['judul' => $book['judul']],
                $book
            );
        }
    }
}