<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat halaman utama
        Page::factory()->home()->create();
        Page::factory()->about()->create();
        Page::factory()->services()->create();
        Page::factory()->contact()->create();

        // Buat beberapa halaman custom tambahan
        Page::factory(3)->create();
    }
}
