<?php

namespace Database\Factories;

use App\Models\Courier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Courier>
 */
class CourierFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone_number' => '+62'.fake()->unique()->numerify('8##########'),
            'vehicle_type' => fake()->randomElement(['motorcycle', 'car', 'bicycle', 'van']),
            'vehicle_plate_number' => strtoupper(fake()->unique()->bothify('? #### ??')),
            'level' => fake()->numberBetween(1, 5),
            'service_area' => fake()->city(),
            'joined_at' => fake()->dateTimeBetween('-2 years')->format('Y-m-d'),
            'is_active' => fake()->boolean(90),
        ];
    }
}
