<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil semua categories
        $categories = Category::all();

        if ($categories->isEmpty()) {
            // Jika belum ada category, buat dulu
            $this->call(CategorySeeder::class);
            $categories = Category::all();
        }

        // Buat 3 posts untuk setiap kategori
        foreach ($categories as $category) {
            Post::factory(3)
                ->forCategory($category)
                ->create();
        }

        // Atau buat posts dengan random categories
        // Post::factory(20)->create();

        // Buat beberapa unpublished posts
        Post::factory(2)
            ->unpublished()
            ->create();
    }
}
