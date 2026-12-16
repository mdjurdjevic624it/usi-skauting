<?php

namespace Database\Seeders;

use App\Models\Klub;
use Illuminate\Database\Seeder;

class KlubSeeder extends Seeder
{
    public function run(): void
    {
        Klub::create([
            'naziv' => 'FK Radnički',
            'grad' => 'Sremska Mitrovica',
            'drzava' => 'Srbija',
        ]);

        Klub::create([
            'naziv' => 'FK Inđija',
            'grad' => 'Inđija',
            'drzava' => 'Srbija',
        ]);
    }
}
