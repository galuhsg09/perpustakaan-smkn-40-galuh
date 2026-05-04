<?php

namespace Database\Seeders;

use App\Models\Anggota;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AnggotaSeeder extends Seeder
{
    public function run(): void
    {
        Anggota::create([
            'nama' => 'safira galuh',
            'email' => 'safira@gmail.com',
            'alamat' => 'Jl. Merdeka No. 4',
            'telepon' => '08122233344',
            'password' => bcrypt('password123'),
        ]);
    }
}