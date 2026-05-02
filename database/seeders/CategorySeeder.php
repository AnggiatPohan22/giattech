<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat kategori khusus manual
        Category::create([
            'name' => 'Web Development',
            'slug' => 'web-development',
            'description' => 'Articles about web development technologies and best practices',
        ]);

        Category::create([
            'name' => 'IT Tips & Tricks',
            'slug' => 'it-tips-tricks',
            'description' => 'Helpful IT tips and tricks for businesses and individuals',
        ]);

        Category::create([
            'name' => 'E-Commerce Solutions',
            'slug' => 'ecommerce-solutions',
            'description' => 'Information about e-commerce and online business solutions',
        ]);

        Category::create([
            'name' => 'Business Insights',
            'slug' => 'business-insights',
            'description' => 'Business insights and industry updates',
        ]);

        // Atau generate random categories (optional)
        // Category::factory(5)->create();
    }
}
