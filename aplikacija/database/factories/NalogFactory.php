<?php

namespace Database\Factories;

use App\Models\Igrac;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class NalogFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'tip' => fake()->regexify('[A-Za-z0-9]{20}'),
            'rok' => fake()->date(),
            'stanje' => fake()->regexify('[A-Za-z0-9]{20}'),
            'igrac_id' => Igrac::factory(),
            'skaut_id' => User::factory(),
        ];
    }
}
