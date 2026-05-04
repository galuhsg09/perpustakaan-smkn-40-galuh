<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        Buku::create([
            'judul' => 'Belajar Laravel',
            'pengarang' => 'Taylor Otwell',
            'isbn' => '978-1234567890',
            'kategori' => 'Programming',
            'stok' => 10,
        ]);

        Buku::create([
            'judul' => 'PHP untuk Pemula',
            'pengarang' => 'John Doe',
            'isbn' => '978-0987654321',
            'kategori' => 'Programming',
            'stok' => 5,
        ]);

        Buku::create([
            'judul' => 'Database Design',
            'pengarang' => 'Jane Smith',
            'isbn' => '978-1122334455',
            'kategori' => 'Database',
            'stok' => 8,
        ]);
    }
}