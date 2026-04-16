<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
    use HasFactory;
    protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'isbn',
        'stok',
        'kategori',
        'deskripsi',
    ];

    // Relasi: Satu buku bisa dipinjam berkali-kali (Many)
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    // Relasi: Rating dari peminjaman yang sudah diberi rating
    public function ratings()
    {
        return $this->hasMany(Loan::class)->whereNotNull('rating');
    }

    // Hitung rata-rata rating buku
    public function averageRating()
    {
        return $this->ratings()->avg('rating');
    }

    // Hitung jumlah rating
    public function totalRatings()
    {
        return $this->ratings()->count();
    }

    public function isAvailable()
    {
        return $this->stok > 0;
    }
}
