<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $korisnici = [
            ['name' => 'Aleksandar Marković', 'email' => 'aleksandar.markovic@fkmorava.rs', 'uloga' => 'direktor'],
            ['name' => 'Nikola Janković', 'email' => 'nikola.jankovic@fkmorava.rs', 'uloga' => 'terenski'],
            ['name' => 'Milan Petrić', 'email' => 'milan.petric@fkmorava.rs', 'uloga' => 'terenski'],
            ['name' => 'Jovana Ilić', 'email' => 'jovana.ilic@fkmorava.rs', 'uloga' => 'video'],
        ];

        foreach ($korisnici as $korisnik) {
            User::create([
                ...$korisnik,
                'password' => 'password',
                'email_verified_at' => now(),
            ]);
        }
    }
}
