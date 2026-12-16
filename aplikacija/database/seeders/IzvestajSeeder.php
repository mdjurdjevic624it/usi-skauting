<?php

namespace Database\Seeders;

use App\Models\Izvestaj;
use App\Models\Nalog;
use App\Models\User;
use Illuminate\Database\Seeder;

class IzvestajSeeder extends Seeder
{
    public function run(): void
    {
        $jovana = User::where('email', 'jovana.ilic@fkmorava.rs')->firstOrFail();
        $nalog = Nalog::where('skaut_id', $jovana->id)->where('tip', 'video')->firstOrFail();

        Izvestaj::create([
            'nalog_id' => $nalog->id,
            'stanje' => 'podnet',
            'snimak' => 'Isečci, utakmica 28.11.2026.',
            'tehnika' => 3,
            'taktika' => 3,
            'fizika' => 3,
            'preporuka' => 'pratiti dalje',
            'datum_predaje' => '2026-12-03 21:00:00',
        ]);
    }
}
