<?php

namespace App\Services;

use App\Models\Igrac;
use Illuminate\Validation\ValidationException;

class OdlukaService
{
    public function promeni(Igrac $igrac, string $noviStatus, string $razlog): void
    {
        if (! $igrac->imaPodnetIzvestaj()) {
            throw ValidationException::withMessages([
                'status' => 'Odluka traži bar jedan podnet izveštaj. Nacrt se ne računa.',
            ]);
        }

        $dozvoljeni = $igrac->dozvoljeniPrelazi();

        if (! in_array($noviStatus, $dozvoljeni, true)) {
            throw ValidationException::withMessages([
                'status' => 'Iz statusa '.$igrac->status.' taj prelaz nije dozvoljen.',
            ]);
        }

        if (trim($razlog) === '') {
            throw ValidationException::withMessages([
                'razlog_statusa' => 'Razlog je obavezan.',
            ]);
        }

        $igrac->update([
            'status' => $noviStatus,
            'razlog_statusa' => trim($razlog),
            'datum_statusa' => now()->toDateString(),
        ]);
    }
}
