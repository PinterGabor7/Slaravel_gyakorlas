<?php

namespace Database\Factories;

use App\Models\Training;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Training>
 */
class TrainingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "name" => fake()->randomElement([
                'Liam Carter',
                'Emma Wilson',
                'Noah Bennett',
                'Olivia Brooks',
                'Ethan Parker',
                'Sophia Mitchell',
                'Lucas Reed',
                'Ava Thompson',
                'Mason Cooper',
                'Isabella Hayes',
            ]),
            "trainer" => fake()->name(),
            "starts_at" => fake()->dateTimeBetween($startDate='now', $endDate='+30 days')->setTime(
                fake()->randomElement([8, 9, 10, 11, 13, 14, 15, 16, 17, 18, 19]),
                fake()->randomElement([0, 30])
            ),
            "duration" => fake()->randomElement([45, 60, 90]),
            "price" => fake()->randomElement([1500, 2000, 2500, 3000]),
            "free_spots" => fake()->numberBetween(1, 20)
        ];
    }

    public function soldOut(): static
    {
        return $this->state([
            "free_spots" => 0,
        ]);
    }

    public function past(): static
    {
        return $this->state([
            "starts_at" => fake()->dateTimeBetween($startDate='-30 days', $endDate='-1 days')->setTime(
                fake()->randomElement([8, 9, 10, 11, 13, 14, 15, 16, 17, 18, 19]),
                fake()->randomElement([0, 30])
            ),
        ]);
    }
}
