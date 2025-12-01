<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator Sipena',
            'email' => 'admin@sipena.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '08123456789',
            'address' => 'Kantor Pusat'
        ]);

        User::create([
            'name' => 'Petugas Sipena',
            'email' => 'petugas@sipena.com',
            'password' => Hash::make('password123'),
            'role' => 'pegawai',
            'phone' => '08987654321',
            'address' => 'Meja Depan'
        ]);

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