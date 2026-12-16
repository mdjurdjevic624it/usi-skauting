<?php

namespace App\Http\Controllers;

use App\Http\Requests\IgracStoreRequest;
use App\Http\Requests\IgracUpdateRequest;
use App\Models\Igrac;
use App\Models\Klub;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IgracController extends Controller
{
    public function index(Request $request): View
    {
        $this->samoDirektor($request);

        $igraci = Igrac::query()->with('klub')->orderBy('prezime')->orderBy('ime')->get();

        return view('igrac.index', [
            'igraci' => $igraci,
        ]);
    }

    public function create(Request $request): View
    {
        $this->samoDirektor($request);

        return view('igrac.create', [
            'klubovi' => Klub::query()->orderBy('naziv')->get(),
        ]);
    }

    public function store(IgracStoreRequest $request): RedirectResponse
    {
        $this->samoDirektor($request);

        $igrac = Igrac::create([
            ...$request->validated(),
            'status' => 'evidentiran',
        ]);

        return redirect()->route('igraci.show', $igrac);
    }

    public function show(Request $request, Igrac $igrac): View
    {
        $this->samoDirektor($request);

        $igrac->load([
            'klub',
            'nalozi' => fn ($q) => $q->with('skaut')->orderByDesc('id'),
            'izvestaji' => fn ($q) => $q->with('nalog.skaut')->orderByDesc('datum_predaje'),
        ]);

        return view('igrac.show', [
            'igrac' => $igrac,
            'skautovi' => User::query()
                ->whereIn('uloga', ['terenski', 'video'])
                ->orderByRaw("case uloga when 'terenski' then 0 when 'video' then 1 else 2 end")
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function edit(Request $request, Igrac $igrac): View
    {
        $this->samoDirektor($request);

        return view('igrac.edit', [
            'igrac' => $igrac,
            'klubovi' => Klub::query()->orderBy('naziv')->get(),
        ]);
    }

    public function update(IgracUpdateRequest $request, Igrac $igrac): RedirectResponse
    {
        $this->samoDirektor($request);
        $igrac->update($request->validated());

        return redirect()->route('igraci.show', $igrac);
    }

    public function destroy(Request $request, Igrac $igrac): RedirectResponse
    {
        $this->samoDirektor($request);

        if ($igrac->nalozi()->exists()) {
            return redirect()
                ->route('igraci.show', $igrac)
                ->with('status', 'Igrač ima naloge i ne može da se obriše.');
        }

        $igrac->delete();

        return redirect()->route('igraci.index');
    }

    private function samoDirektor(Request $request): void
    {
        if (! $request->user()->jeDirektor()) {
            abort(403);
        }
    }
}
