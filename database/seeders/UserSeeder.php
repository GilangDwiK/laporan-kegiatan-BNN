<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pegawai
        User::create([
            'name' => 'Pegawai BNN',
            'username' => 'pegawai123',
            'role' => 'pegawai',
            'password' => Hash::make('11111'), 
        ]);

        // 2. Akun Admin
        User::create([
            'name' => 'Administrator',
            'username' => 'admin123',
            'role' => 'admin',
            'password' => Hash::make('55555'),
        ]);
    }
}