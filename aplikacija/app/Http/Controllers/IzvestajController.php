<?php

namespace App\Http\Controllers;

use App\Http\Requests\IzvestajStoreRequest;
use App\Http\Requests\IzvestajUpdateRequest;
use App\Models\Izvestaj;
use Illuminate\Http\Request;

class IzvestajController extends Controller
{
    public function index(Request $request)
    {
        $izvestajs = Izvestaj::all();

        return view('izvestaj.index', [
            'izvestajs' => $izvestajs,
        ]);
    }

    public function create(Request $request)
    {
        return view('izvestaj.create');
    }

    public function store(IzvestajStoreRequest $request)
    {
        $izvestaj = Izvestaj::create($request->validated());

        $request->session()->flash('izvestaj.id', $izvestaj->id);

        return redirect()->route('izvestaji.index');
    }

    public function show(Request $request, Izvestaj $izvestaj)
    {
        return view('izvestaj.show', [
            'izvestaj' => $izvestaj,
        ]);
    }

    public function edit(Request $request, Izvestaj $izvestaj)
    {
        return view('izvestaj.edit', [
            'izvestaj' => $izvestaj,
        ]);
    }

    public function update(IzvestajUpdateRequest $request, Izvestaj $izvestaj)
    {
        $izvestaj->update($request->validated());

        $request->session()->flash('izvestaj.id', $izvestaj->id);

        return redirect()->route('izvestaji.index');
    }

    public function destroy(Request $request, Izvestaj $izvestaj)
    {
        $izvestaj->delete();

        return redirect()->route('izvestaji.index');
    }
}
