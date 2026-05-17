<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Membuat akun login otomatis untuk testing
        User::create([
            'name' => 'Hurul Aini',
            'email' => 'hurul@gmail.com',
            'password' => Hash::make('password123'), // Password otomatis dienkripsi
        ]);

        // 2. Memanggil seeder burger kamu agar datanya ikut masuk
        $this->call([
            BurgerSeeder::class,
        ]);
    }
}