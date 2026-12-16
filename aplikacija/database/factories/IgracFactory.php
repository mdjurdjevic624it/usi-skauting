<?php

namespace Database\Factories;

use App\Models\Klub;
use Illuminate\Database\Eloquent\Factories\Factory;

class IgracFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'ime' => fake()->regexify('[A-Za-z0-9]{80}'),
            'prezime' => fake()->regexify('[A-Za-z0-9]{80}'),
            'pozicija' => fake()->regexify('[A-Za-z0-9]{20}'),
            'datum_rodjenja' => fake()->date(),
            'status' => fake()->regexify('[A-Za-z0-9]{40}'),
            'razlog_statusa' => fake()->word(),
            'datum_statusa' => fake()->date(),
            'klub_id' => Klub::factory(),
        ];
    }
}
