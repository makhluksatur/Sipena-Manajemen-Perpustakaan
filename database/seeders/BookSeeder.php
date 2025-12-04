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
                'judul' => 'Atomic Habits',
                'penulis' => 'James Clear',
                'penerbit' => 'Penguin Random House',
                'tahun_terbit' => 2018,
                'kategori' => 'Self-Help',
                'stok' => 15,
                'average_rating' => 4.9,
                'cover' => null, 
                'max_hari_pinjam' => 7,
                'denda_per_hari' => 1000,
            ],
            [
                'judul' => 'Filosofi Teras',
                'penulis' => 'Henry Manampiring',
                'penerbit' => 'Kompas',
                'tahun_terbit' => 2019,
                'kategori' => 'Filsafat',
                'stok' => 8,
                'average_rating' => 4.8,
                'cover' => null,
                'max_hari_pinjam' => 7,
                'denda_per_hari' => 1000,
            ],
            [
                'judul' => 'Belajar Laravel 11 untuk Pemula',
                'penulis' => 'Taylor Otwell',
                'penerbit' => 'Laravel Press',
                'tahun_terbit' => 2024,
                'kategori' => 'Teknologi',
                'stok' => 20,
                'average_rating' => 5.0,
                'cover' => null,
                'max_hari_pinjam' => 5, // Buku IT cepat kembali
                'denda_per_hari' => 2000, // Denda lebih mahal
            ],
            // ... Tambahkan buku lainnya sebanyak yang Anda mau di sini ...
        ];

        foreach($books as $book) {
            Book::create($book);
        }
    }
}