<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Page>
 */
class PageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->unique()->words(3, true);
        
        return [
            'title' => ucfirst($title),
            'slug' => Str::slug($title),
            'content' => $this->faker->paragraphs(8, true),
            'excerpt' => $this->faker->sentence(20),
            'page_type' => 'custom',
            'is_published' => true,
            'show_in_menu' => true,
            'order' => 0,
            'published_at' => now(),
        ];
    }

    /**
     * State untuk halaman Home
     */
    public function home(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'title' => 'Home',
                'slug' => 'home',
                'page_type' => 'home',
                'content' => '<h1>Welcome to Our Website</h1><p>This is the home page with our services.</p>',
                'excerpt' => 'Welcome to our professional services website',
                'order' => 1,
            ];
        });
    }

    /**
     * State untuk halaman About
     */
    public function about(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'title' => 'About Us',
                'slug' => 'about',
                'page_type' => 'about',
                'content' => '<h1>About Us</h1><p>We provide professional IT services and web development solutions.</p>',
                'excerpt' => 'Learn more about our company and services',
                'order' => 2,
            ];
        });
    }

    /**
     * State untuk halaman Services
     */
    public function services(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'title' => 'Our Services',
                'slug' => 'services',
                'page_type' => 'services',
                'content' => '<h1>Our Services</h1><p>We offer IT Support, Web Development, IT Freelance, and E-Commerce solutions.</p>',
                'excerpt' => 'Explore all our professional services',
                'order' => 3,
            ];
        });
    }

    /**
     * State untuk halaman Contact
     */
    public function contact(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'title' => 'Contact Us',
                'slug' => 'contact',
                'page_type' => 'contact',
                'content' => '<h1>Contact Us</h1><p>Get in touch with us for any inquiries or project discussions.</p>',
                'excerpt' => 'Contact our team today',
                'order' => 4,
            ];
        });
    }
}
