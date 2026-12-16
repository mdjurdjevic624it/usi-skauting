<?php

namespace App\Http\Controllers;

use App\Models\Izvestaj;
use App\Models\Nalog;
use App\Services\IzvestajService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MojNalogController extends Controller
{
    public function index(Request $request): View
    {
        $nalozi = Nalog::query()
            ->where('skaut_id', $request->user()->id)
            ->where('stanje', 'otvoren')
            ->with('igrac.klub')
            ->orderBy('rok')
            ->get();

        return view('moji-nalozi.index', [
            'nalozi' => $nalozi,
        ]);
    }

    public function edit(Request $request, Nalog $nalog): View
    {
        $this->samoVlasnik($request, $nalog);

        if ($poruka = $this->zastoNeMoze($nalog)) {
            return view('moji-nalozi.zatvoren', [
                'poruka' => $poruka,
            ]);
        }

        $nalog->load('igrac.klub', 'izvestaj');

        $raniji = Izvestaj::query()
            ->where('stanje', 'podnet')
            ->whereHas('nalog', fn ($q) => $q->where('igrac_id', $nalog->igrac_id))
            ->with('nalog.skaut')
            ->orderByDesc('datum_predaje')
            ->get();

        return view('moji-nalozi.edit', [
            'nalog' => $nalog,
            'izvestaj' => $nalog->izvestaj,
            'raniji' => $raniji,
        ]);
    }

    public function nacrt(Request $request, Nalog $nalog, IzvestajService $izvestaji): RedirectResponse
    {
        $this->samoVlasnik($request, $nalog);
        $izvestaji->sacuvajNacrt($nalog, $request->all());

        return redirect()
            ->route('moji-nalozi.edit', $nalog)
            ->with('status', 'Nacrt je sačuvan. Nalog je i dalje otvoren.');
    }

    public function predaj(Request $request, Nalog $nalog, IzvestajService $izvestaji): RedirectResponse
    {
        $this->samoVlasnik($request, $nalog);
        $izvestaji->predaj($nalog, $request->all());

        return redirect()->route('moji-nalozi.potvrda', $nalog);
    }

    public function potvrda(Request $request, Nalog $nalog): View
    {
        $this->samoVlasnik($request, $nalog);
        $nalog->load('igrac', 'izvestaj');

        if ($nalog->stanje !== 'zavrsen' || $nalog->izvestaj?->stanje !== 'podnet') {
            return view('moji-nalozi.zatvoren', [
                'poruka' => 'Za ovaj nalog još nema predaje.',
            ]);
        }

        return view('moji-nalozi.potvrda', [
            'nalog' => $nalog,
        ]);
    }

    private function samoVlasnik(Request $request, Nalog $nalog): void
    {
        if ($nalog->skaut_id !== $request->user()->id) {
            abort(403);
        }
    }

    private function zastoNeMoze(Nalog $nalog): ?string
    {
        if ($nalog->stanje === 'otkazan') {
            return 'Nalog je otkazan. Predaja nije primljena.';
        }

        if ($nalog->stanje === 'zavrsen') {
            return 'Izveštaj je već predat.';
        }

        return null;
    }
}
