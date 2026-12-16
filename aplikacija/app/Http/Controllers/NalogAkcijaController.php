<?php

namespace App\Http\Controllers;

use App\Models\Igrac;
use App\Models\Nalog;
use App\Models\User;
use App\Services\NalogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NalogAkcijaController extends Controller
{
    public function store(Request $request, Igrac $igrac, NalogService $nalozi): RedirectResponse
    {
        $this->samoDirektor($request);

        $podaci = $request->validate([
            'tip' => ['required', 'in:teren,video'],
            'skaut_id' => ['required', 'integer', 'exists:users,id'],
            'rok' => ['required', 'date'],
        ]);

        $skaut = User::query()->findOrFail($podaci['skaut_id']);
        $nalozi->otvori($igrac, $skaut, $podaci['tip'], $podaci['rok']);

        return redirect()
            ->route('igraci.show', $igrac)
            ->with('status', 'Nalog je otvoren.');
    }

    public function otkazi(Request $request, Nalog $nalog, NalogService $nalozi): RedirectResponse
    {
        $this->samoDirektor($request);
        $igrac = $nalog->igrac;
        $nalozi->otkazi($nalog);

        return redirect()
            ->route('igraci.show', $igrac)
            ->with('status', 'Nalog je otkazan.');
    }

    private function samoDirektor(Request $request): void
    {
        if (! $request->user()->jeDirektor()) {
            abort(403);
        }
    }
}
