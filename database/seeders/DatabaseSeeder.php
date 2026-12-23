<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Panggil seeder produk untuk mengisi 10 dataset skincare lokal
        $this->call([
            ProductSeeder::class,
        ]);

        // 2. Buat atau perbarui test user jika belum ada
        User::firstOrCreate(
            ['email' => 'melda@gmail.com'],
            ['name' => 'Melda Eliyana', 'password' => bcrypt('password123')]
        );
    }
}