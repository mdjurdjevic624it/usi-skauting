<?php

namespace Database\Seeders;

use App\Models\Igrac;
use App\Models\Nalog;
use App\Models\User;
use Illuminate\Database\Seeder;

class NalogSeeder extends Seeder
{
    public function run(): void
    {
        $nikola = User::where('email', 'nikola.jankovic@fkmorava.rs')->firstOrFail();
        $jovana = User::where('email', 'jovana.ilic@fkmorava.rs')->firstOrFail();
        $luka = Igrac::where('prezime', 'Stojanović')->firstOrFail();
        $petar = Igrac::where('prezime', 'Vasić')->firstOrFail();

        Nalog::create([
            'igrac_id' => $luka->id,
            'skaut_id' => $nikola->id,
            'tip' => 'teren',
            'rok' => '2026-12-15',
            'stanje' => 'otvoren',
        ]);

        Nalog::create([
            'igrac_id' => $petar->id,
            'skaut_id' => $nikola->id,
            'tip' => 'teren',
            'rok' => '2026-12-01',
            'stanje' => 'otvoren',
        ]);

        Nalog::create([
            'igrac_id' => $luka->id,
            'skaut_id' => $jovana->id,
            'tip' => 'video',
            'rok' => '2026-12-10',
            'stanje' => 'zavrsen',
        ]);
    }
}
