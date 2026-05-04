<?php

namespace Database\Seeders;

use App\Models\Peminjaman;
use Illuminate\Database\Seeder;

class PeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        Peminjaman::create([
            'anggota_id' => 1,
            'buku_id' => 1,
            'tanggal_pinjam' => now()->subDays(5),
            'tanggal_kembali' => now()->addDays(5),
            'status' => 'dipinjam',
        ]);

        Peminjaman::create([
            'anggota_id' => 2,
            'buku_id' => 2,
            'tanggal_pinjam' => now()->subDays(10),
            'tanggal_kembali' => now()->subDays(2),
            'status' => 'dikembalikan',
        ]);

        Peminjaman::create([
            'anggota_id' => 3,
            'buku_id' => 3,
            'tanggal_pinjam' => now()->subDays(3),
            'tanggal_kembali' => now()->addDays(7),
            'status' => 'dipinjam',
        ]);
    }
}