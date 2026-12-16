<?php

namespace Database\Seeders;

use App\Models\Igrac;
use App\Models\Klub;
use Illuminate\Database\Seeder;

class IgracSeeder extends Seeder
{
    public function run(): void
    {
        $radnicki = Klub::where('naziv', 'FK Radnički')->firstOrFail();
        $indjija = Klub::where('naziv', 'FK Inđija')->firstOrFail();

        Igrac::create([
            'ime' => 'Luka',
            'prezime' => 'Stojanović',
            'pozicija' => 'krilo',
            'datum_rodjenja' => '2004-03-18',
            'status' => 'u praćenju',
            'klub_id' => $radnicki->id,
        ]);

        Igrac::create([
            'ime' => 'Petar',
            'prezime' => 'Vasić',
            'pozicija' => 'bek',
            'datum_rodjenja' => '1999-11-02',
            'status' => 'u praćenju',
            'klub_id' => $indjija->id,
        ]);
    }
}
