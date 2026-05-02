<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat 4 service utama
        Service::factory()->itSupport()->create();
        Service::factory()->itFreelance()->create();
        Service::factory()->webDevelopment()->create();
        Service::factory()->otaEcommerce()->create();

        // Atau buat beberapa service tambahan random
        // Service::factory(3)->create();
    }
}
