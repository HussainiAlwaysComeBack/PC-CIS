<?php

namespace Database\Factories;

use App\Models\QueueTicket;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\QueueTicket>
 */
class QueueTicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        // This automatically creates a new patient for every ticket
        'patient_id' => \App\Models\patients::factory(), 
        
        'token_number' => 'T-' . fake()->unique()->numberBetween(100, 999),
        'current_symptoms' => fake()->sentence(),
        'status' => 'waiting',
        'is_remote' => fake()->boolean(),
    ];
}
}
