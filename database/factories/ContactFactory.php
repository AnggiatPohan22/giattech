<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Contact>
 */
class ContactFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'subject' => $this->faker->sentence(5),
            'message' => $this->faker->paragraphs(2, true),
            'is_read' => $this->faker->boolean(70), // 70% read
            'reply' => $this->faker->optional(0.5)->paragraphs(1, true), // 50% have reply
            'replied_at' => $this->faker->optional(0.5)->dateTimeBetween('-30 days', 'now'),
            'ip_address' => $this->faker->ipv4(),
        ];
    }

    /**
     * State untuk unread messages
     */
    public function unread(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'is_read' => false,
                'reply' => null,
                'replied_at' => null,
            ];
        });
    }

    /**
     * State untuk read messages with reply
     */
    public function withReply(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'is_read' => true,
                'reply' => $this->faker->paragraphs(2, true),
                'replied_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
            ];
        });
    }

    /**
     * State untuk inquiry tentang services
     */
    public function serviceInquiry(): static
    {
        return $this->state(function (array $attributes) {
            $services = [
                'IT Support',
                'IT Freelance',
                'Web Development',
                'OTA E-Commerce Villa'
            ];
            
            return [
                'subject' => 'Inquiry about ' . $this->faker->randomElement($services),
                'message' => 'I am interested in your ' . $this->faker->randomElement($services) . ' service. Can you provide more details?',
            ];
        });
    }
}
