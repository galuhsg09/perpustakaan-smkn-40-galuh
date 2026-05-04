<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $fillable = [
        'judul',
        'pengarang',
        'isbn',
        'kategori',
        'stok',
        'gambar',
    ];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
