<?php

namespace Database\Factories;

use App\Models\Nalog;
use Illuminate\Database\Eloquent\Factories\Factory;

class IzvestajFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'nalog_id' => Nalog::factory(),
            'stanje' => fake()->regexify('[A-Za-z0-9]{20}'),
            'protivnik' => fake()->regexify('[A-Za-z0-9]{120}'),
            'datum_utakmice' => fake()->date(),
            'takmicenje' => fake()->regexify('[A-Za-z0-9]{120}'),
            'utisak' => fake()->text(),
            'snimak' => fake()->word(),
            'tehnika' => fake()->randomNumber(),
            'taktika' => fake()->randomNumber(),
            'fizika' => fake()->randomNumber(),
            'karakter' => fake()->randomNumber(),
            'prednosti' => fake()->text(),
            'mane' => fake()->text(),
            'preporuka' => fake()->regexify('[A-Za-z0-9]{40}'),
            'datum_predaje' => fake()->dateTime(),
        ];
    }
}
