<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\patients>
 */
class PatientsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //This creates a User and gets their ID automatically
        'user_id' => User::factory(), 
        'name' => fake()->name(),
        'ic_number' => fake()->unique()->bothify('######-##-####'), // Realistic IC format
        'address' => fake()->address(),
        'phone_number' => fake()->phoneNumber(),
        'allergies' => fake()->sentence(),
        ];
    }
}
