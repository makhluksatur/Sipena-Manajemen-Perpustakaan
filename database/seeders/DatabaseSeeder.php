<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Book;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Panggil seeder-seeder yang sudah dipisah tadi
        $this->call([
            UserSeeder::class,
            BookSeeder::class,
            // Nanti bisa tambah lagi, misal: CategorySeeder::class
        ]);
    }
}