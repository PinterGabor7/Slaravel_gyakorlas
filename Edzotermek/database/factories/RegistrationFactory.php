<?php

namespace Database\Factories;

use App\Models\Registration;
use App\Models\Training;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Registration>
 */
class RegistrationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "training_id" => Training::Factory(),
            "email" => fake()->email(),
            "member_name" => fake()->name(),
            "persons" => fake()->numberBetween(1, 3)
        ];
    }
}
