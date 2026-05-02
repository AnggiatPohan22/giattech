<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat beberapa contact unread
        Contact::factory(5)
            ->unread()
            ->create();

        // Buat beberapa contact dengan reply
        Contact::factory(8)
            ->withReply()
            ->create();

        // Buat beberapa service inquiry
        Contact::factory(6)
            ->serviceInquiry()
            ->create();

        // Atau buat random contact messages
        // Contact::factory(20)->create();
    }
}
