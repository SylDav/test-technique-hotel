<?php

namespace Database\Factories;

use App\Enums\StayStatus;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Stay>
 */
class StayFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'room_number' => fake()->numberBetween(100, 999),
            'start_date' => fake()->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
            'end_date' => fake()->dateTimeBetween('now', '+1 month')->format('Y-m-d'),
            'price' => fake()->randomFloat(2, 50, 500),
            'status' => fake()->randomElement(StayStatus::all()),
            'customer_id' => fn () => Customer::inRandomOrder()->value('id')
                ?? Customer::factory()->create()->id,
        ];
    }
}
