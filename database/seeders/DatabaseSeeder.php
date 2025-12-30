<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Memanggil UserSeeder agar akun Admin (admin123) & Pegawai (pegawai123) dibuat
        $this->call([
            UserSeeder::class,
        ]);
    }
}