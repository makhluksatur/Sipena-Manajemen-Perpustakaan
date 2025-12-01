<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;
    protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'kategori',
        'stok',
        'cover',
        'deskripsi',
        'max_hari_pinjam', 
        'denda_per_hari',  
        'average_rating'
    ];

    public function reviews()
    {
        return $this->hasMany(Review::class, 'id');
    }
}