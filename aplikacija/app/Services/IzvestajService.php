<?php

namespace App\Services;

use App\Models\Izvestaj;
use App\Models\Nalog;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class IzvestajService
{
    public function sacuvajNacrt(Nalog $nalog, array $unos): Izvestaj
    {
        $this->proveriDaMozeDaSePise($nalog);
        $polja = $this->polja($unos);
        $greske = [];

        foreach (['tehnika', 'taktika', 'fizika', 'karakter'] as $ocena) {
            if ($polja[$ocena] !== null && ! $this->ocenaJeDobra($polja[$ocena])) {
                $greske[$ocena] = 'Ocena je od 1 do 5.';
            }
        }

        if ($polja['preporuka'] !== null && ! in_array($polja['preporuka'], Izvestaj::PREPORUKE, true)) {
            $greske['preporuka'] = 'Preporuka nije poznata.';
        }

        if ($greske !== []) {
            throw ValidationException::withMessages($greske);
        }

        return $this->upisi($nalog, $polja, false);
    }

    public function predaj(Nalog $nalog, array $unos): Izvestaj
    {
        $this->proveriDaMozeDaSePise($nalog);
        $polja = $this->polja($unos);
        $this->proveriKompletnost($nalog, $polja);

        return $this->upisi($nalog, $polja, true);
    }

    public function proveriDaMozeDaSePise(Nalog $nalog): void
    {
        if ($nalog->stanje === 'otkazan') {
            throw ValidationException::withMessages([
                'nalog' => 'Nalog je otkazan. Predaja nije primljena.',
            ]);
        }

        if ($nalog->stanje === 'zavrsen' || $nalog->izvestaj?->stanje === 'podnet') {
            throw ValidationException::withMessages([
                'nalog' => 'Izveštaj za ovaj nalog je već predat.',
            ]);
        }
    }

    private function upisi(Nalog $nalog, array $polja, bool $predaja): Izvestaj
    {
        return DB::transaction(function () use ($nalog, $polja, $predaja) {
            $izvestaj = $nalog->izvestaj ?: new Izvestaj(['nalog_id' => $nalog->id]);
            $izvestaj->fill($polja);
            $izvestaj->stanje = $predaja ? 'podnet' : 'nacrt';
            $izvestaj->datum_predaje = $predaja ? now() : null;
            $izvestaj->save();

            if ($predaja) {
                $nalog->update(['stanje' => 'zavrsen']);
            }

            return $izvestaj;
        });
    }

    private function polja(array $unos): array
    {
        $polja = [];

        foreach (['protivnik', 'takmicenje', 'utisak', 'snimak', 'prednosti', 'mane', 'preporuka', 'datum_utakmice'] as $kljuc) {
            $vrednost = $unos[$kljuc] ?? null;
            $polja[$kljuc] = $vrednost === '' ? null : $vrednost;
        }

        foreach (['tehnika', 'taktika', 'fizika', 'karakter'] as $ocena) {
            $vrednost = $unos[$ocena] ?? null;
            $polja[$ocena] = $vrednost === '' || $vrednost === null ? null : (int) $vrednost;
        }

        return $polja;
    }

    private function proveriKompletnost(Nalog $nalog, array $polja): void
    {
        $greske = [];

        if ($nalog->tip === 'teren') {
            foreach (['protivnik' => 'Protivnik', 'datum_utakmice' => 'Datum utakmice', 'takmicenje' => 'Takmičenje', 'utisak' => 'Utisak'] as $kljuc => $naziv) {
                if (empty($polja[$kljuc])) {
                    $greske[$kljuc] = $naziv.' je obavezan.';
                }
            }
        }

        if ($nalog->tip === 'video' && empty($polja['snimak'])) {
            $greske['snimak'] = 'Snimak je obavezan.';
        }

        foreach (['tehnika', 'taktika', 'fizika'] as $ocena) {
            if (! $this->ocenaJeDobra($polja[$ocena])) {
                $greske[$ocena] = 'Ocena je od 1 do 5.';
            }
        }

        if ($nalog->tip === 'teren' && ! $this->ocenaJeDobra($polja['karakter'])) {
            $greske['karakter'] = 'Ocena karaktera je obavezna i ide od 1 do 5.';
        }

        if ($polja['karakter'] !== null && ! $this->ocenaJeDobra($polja['karakter'])) {
            $greske['karakter'] = 'Ocena karaktera ide od 1 do 5.';
        }

        if (! in_array($polja['preporuka'], Izvestaj::PREPORUKE, true)) {
            $greske['preporuka'] = 'Preporuka je obavezna.';
        }

        if ($greske !== []) {
            throw ValidationException::withMessages($greske);
        }
    }

    private function ocenaJeDobra(mixed $ocena): bool
    {
        return is_int($ocena) && $ocena >= 1 && $ocena <= 5;
    }
}
