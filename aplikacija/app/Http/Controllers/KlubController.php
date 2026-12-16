<?php

namespace App\Http\Controllers;

use App\Http\Requests\KlubStoreRequest;
use App\Http\Requests\KlubUpdateRequest;
use App\Models\Klub;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KlubController extends Controller
{
    public function index(Request $request): View
    {
        $this->samoDirektor($request);

        return view('klub.index', [
            'klubovi' => Klub::query()->withCount('igraci')->orderBy('naziv')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $this->samoDirektor($request);

        return view('klub.create');
    }

    public function store(KlubStoreRequest $request): RedirectResponse
    {
        $this->samoDirektor($request);
        Klub::create($request->validated());

        return redirect()->route('klubovi.index');
    }

    public function show(Request $request, Klub $klub): View
    {
        $this->samoDirektor($request);
        $klub->load('igraci');

        return view('klub.show', [
            'klub' => $klub,
        ]);
    }

    public function edit(Request $request, Klub $klub): View
    {
        $this->samoDirektor($request);

        return view('klub.edit', [
            'klub' => $klub,
        ]);
    }

    public function update(KlubUpdateRequest $request, Klub $klub): RedirectResponse
    {
        $this->samoDirektor($request);
        $klub->update($request->validated());

        return redirect()->route('klubovi.show', $klub);
    }

    public function destroy(Request $request, Klub $klub): RedirectResponse
    {
        $this->samoDirektor($request);

        if ($klub->igraci()->exists()) {
            return redirect()
                ->route('klubovi.show', $klub)
                ->with('status', 'Klub ima igrače i ne može da se obriše.');
        }

        $klub->delete();

        return redirect()->route('klubovi.index');
    }

    private function samoDirektor(Request $request): void
    {
        if (! $request->user()->jeDirektor()) {
            abort(403);
        }
    }
}
