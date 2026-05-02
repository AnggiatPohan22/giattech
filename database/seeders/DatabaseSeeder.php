<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Jalankan semua seeders
        $this->call([
            CategorySeeder::class,
            PageSeeder::class,
            ServiceSeeder::class,
            PostSeeder::class,
            ContactSeeder::class,
        ]);

        // Optional: Jika ada User, buat user dummy
        // \App\Models\User::factory(10)->create();
    }
}
