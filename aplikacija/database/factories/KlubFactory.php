<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class KlubFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'naziv' => fake()->regexify('[A-Za-z0-9]{120}'),
            'grad' => fake()->regexify('[A-Za-z0-9]{80}'),
            'drzava' => fake()->regexify('[A-Za-z0-9]{80}'),
        ];
    }
}
