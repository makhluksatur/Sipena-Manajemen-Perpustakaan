<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun ADMIN
        User::create([
            'name' => 'Administrator Sipena',
            'email' => 'admin@sipena.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '08123456789',
            'address' => 'Kantor Pusat'
        ]);

        // 2. Akun PEGAWAI
        User::create([
            'name' => 'Petugas Sirkulasi',
            'email' => 'petugas@sipena.com',
            'password' => Hash::make('password123'),
            'role' => 'pegawai',
            'phone' => '08987654321',
            'address' => 'Meja Depan'
        ]);

        // 3. Akun MAHASISWA (Contoh)
        User::create([
            'name' => 'A. Alya',
            'email' => 'dial@unhas.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa',
            'phone' => '08555555555',
            'address' => 'Makassar'
        ]);
    }
}