<?php

namespace App\Http\Controllers;

use App\Http\Requests\NalogStoreRequest;
use App\Http\Requests\NalogUpdateRequest;
use App\Models\Nalog;
use Illuminate\Http\Request;

class NalogController extends Controller
{
    public function index(Request $request)
    {
        $nalogs = Nalog::all();

        return view('nalog.index', [
            'nalogs' => $nalogs,
        ]);
    }

    public function create(Request $request)
    {
        return view('nalog.create');
    }

    public function store(NalogStoreRequest $request)
    {
        $nalog = Nalog::create($request->validated());

        $request->session()->flash('nalog.id', $nalog->id);

        return redirect()->route('nalozi.index');
    }

    public function show(Request $request, Nalog $nalog)
    {
        return view('nalog.show', [
            'nalog' => $nalog,
        ]);
    }

    public function edit(Request $request, Nalog $nalog)
    {
        return view('nalog.edit', [
            'nalog' => $nalog,
        ]);
    }

    public function update(NalogUpdateRequest $request, Nalog $nalog)
    {
        $nalog->update($request->validated());

        $request->session()->flash('nalog.id', $nalog->id);

        return redirect()->route('nalozi.index');
    }

    public function destroy(Request $request, Nalog $nalog)
    {
        $nalog->delete();

        return redirect()->route('nalozi.index');
    }
}
