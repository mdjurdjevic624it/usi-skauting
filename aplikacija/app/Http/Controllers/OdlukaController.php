<?php

namespace App\Http\Controllers;

use App\Models\Igrac;
use App\Services\OdlukaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OdlukaController extends Controller
{
    public function store(Request $request, Igrac $igrac, OdlukaService $odluke): RedirectResponse
    {
        if (! $request->user()->jeDirektor()) {
            abort(403);
        }

        $podaci = $request->validate([
            'status' => ['required', 'string'],
            'razlog_statusa' => ['required', 'string', 'max:500'],
        ]);

        $odluke->promeni($igrac, $podaci['status'], $podaci['razlog_statusa']);

        return redirect()
            ->route('igraci.show', $igrac)
            ->with('status', 'Status igrača je promenjen.');
    }
}
