<?php

namespace App\Services;

use App\Models\Igrac;
use App\Models\Nalog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class NalogService
{
    public function otvori(Igrac $igrac, User $skaut, string $tip, string $rok): Nalog
    {
        if (! in_array($igrac->status, Igrac::STATUSI_ZA_NALOG, true)) {
            throw ValidationException::withMessages([
                'igrac_id' => 'Za status '.$igrac->status.' nalog se ne otvara.',
            ]);
        }

        $ocekivanaUloga = match ($tip) {
            'teren' => 'terenski',
            'video' => 'video',
            default => null,
        };

        if ($ocekivanaUloga === null || $skaut->uloga !== $ocekivanaUloga) {
            throw ValidationException::withMessages([
                'skaut_id' => 'Izabrani skaut nema ulogu za taj tip naloga.',
            ]);
        }

        $vecOtvoren = Nalog::query()
            ->where('igrac_id', $igrac->id)
            ->where('skaut_id', $skaut->id)
            ->where('stanje', 'otvoren')
            ->exists();

        if ($vecOtvoren) {
            throw ValidationException::withMessages([
                'skaut_id' => 'Taj skaut već ima otvoren nalog za ovog igrača.',
            ]);
        }

        if ($rok === '' || $rok < now()->toDateString()) {
            throw ValidationException::withMessages([
                'rok' => 'Rok je obavezan i ne može biti pre današnjeg datuma.',
            ]);
        }

        return DB::transaction(function () use ($igrac, $skaut, $tip, $rok) {
            $nalog = Nalog::create([
                'igrac_id' => $igrac->id,
                'skaut_id' => $skaut->id,
                'tip' => $tip,
                'rok' => $rok,
                'stanje' => 'otvoren',
            ]);

            if ($igrac->status === 'evidentiran') {
                $igrac->update([
                    'status' => 'u praćenju',
                    'razlog_statusa' => null,
                    'datum_statusa' => null,
                ]);
            }

            return $nalog;
        });
    }

    public function otkazi(Nalog $nalog): void
    {
        if ($nalog->stanje !== 'otvoren') {
            throw ValidationException::withMessages([
                'nalog' => 'Završen nalog ne može da se otkaže. Izveštaj ostaje.',
            ]);
        }

        DB::transaction(function () use ($nalog) {
            $nalog->update(['stanje' => 'otkazan']);

            $igrac = Igrac::query()->lockForUpdate()->findOrFail($nalog->igrac_id);
            $imaOtvoren = $igrac->nalozi()->where('stanje', 'otvoren')->exists();
            $imaPodnet = $igrac->imaPodnetIzvestaj();

            if (! $imaOtvoren && ! $imaPodnet) {
                $igrac->update([
                    'status' => 'evidentiran',
                    'razlog_statusa' => null,
                    'datum_statusa' => null,
                ]);
            }
        });
    }
}
