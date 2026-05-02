<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->words(3, true);
        
        return [
            'title' => ucfirst($title),
            'slug' => Str::slug($title),
            'description' => $this->faker->paragraphs(4, true),
            'short_description' => $this->faker->sentence(12),
            'icon' => 'heroicon-o-wrench-screwdriver',
            'price' => $this->faker->numberBetween(500000, 5000000),
            'service_type' => $this->faker->randomElement(array_keys(Service::serviceTypes())),
            'features' => [
                'Feature 1: ' . $this->faker->sentence(5),
                'Feature 2: ' . $this->faker->sentence(5),
                'Feature 3: ' . $this->faker->sentence(5),
                'Feature 4: ' . $this->faker->sentence(5),
            ],
            'is_active' => true,
            'order' => 0,
            'featured_image' => 'https://picsum.photos/600/400?random=' . rand(1, 1000),
        ];
    }

    /**
     * State untuk IT Support Service
     */
    public function itSupport(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'title' => 'IT Support',
                'slug' => 'it-support',
                'service_type' => 'IT Support',
                'short_description' => 'Professional IT support and maintenance services',
                'description' => '<h2>IT Support Services</h2><p>We provide 24/7 IT support including system maintenance, troubleshooting, and technical assistance.</p>',
                'price' => 1500000,
                'icon' => 'heroicon-o-wrench-screwdriver',
                'features' => [
                    'Feature 1: 24/7 Technical Support',
                    'Feature 2: System Monitoring',
                    'Feature 3: Quick Response Time',
                    'Feature 4: Preventive Maintenance',
                ],
                'order' => 1,
            ];
        });
    }

    /**
     * State untuk IT Freelance Service
     */
    public function itFreelance(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'title' => 'IT Freelance',
                'slug' => 'it-freelance',
                'service_type' => 'IT Freelance',
                'short_description' => 'Flexible IT freelance services for your projects',
                'description' => '<h2>IT Freelance Services</h2><p>Expert IT professionals available on-demand for your specific project needs.</p>',
                'price' => 2000000,
                'icon' => 'heroicon-o-code-bracket',
                'features' => [
                    'Feature 1: Flexible Engagement',
                    'Feature 2: Expert Developers',
                    'Feature 3: Project-based Pricing',
                    'Feature 4: Quick Turnaround',
                ],
                'order' => 2,
            ];
        });
    }

    /**
     * State untuk Web Development Service
     */
    public function webDevelopment(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'title' => 'Web Development',
                'slug' => 'web-development',
                'service_type' => 'Web Development',
                'short_description' => 'Modern web development solutions for your business',
                'description' => '<h2>Web Development Services</h2><p>We create responsive, high-performance websites using latest technologies and best practices.</p>',
                'price' => 3500000,
                'icon' => 'heroicon-o-globe-alt',
                'features' => [
                    'Feature 1: Responsive Design',
                    'Feature 2: SEO Optimized',
                    'Feature 3: Fast Loading Speed',
                    'Feature 4: Modern Technologies',
                ],
                'order' => 3,
            ];
        });
    }

    /**
     * State untuk OTA E-Commerce Villa Service
     */
    public function otaEcommerce(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'title' => 'OTA E-Commerce Villa',
                'slug' => 'ota-ecommerce-villa',
                'service_type' => 'OTA E-Commerce Villa',
                'short_description' => 'Complete OTA and e-commerce solutions for villa rentals',
                'description' => '<h2>OTA E-Commerce Villa Services</h2><p>Comprehensive online travel agency and e-commerce platform setup for villa rental businesses.</p>',
                'price' => 5000000,
                'icon' => 'heroicon-o-building-office-2',
                'features' => [
                    'Feature 1: Multi-Platform Integration',
                    'Feature 2: Booking System',
                    'Feature 3: Payment Gateway',
                    'Feature 4: Management Dashboard',
                ],
                'order' => 4,
            ];
        });
    }
}
