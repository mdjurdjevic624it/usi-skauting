<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\KlubStoreRequest;
use App\Http\Requests\KlubUpdateRequest;
use App\Models\Klub;
use Illuminate\Http\JsonResponse;

class KlubController extends Controller
{
    public function index(): JsonResponse
    {
        $klubovi = Klub::query()->withCount('igraci')->orderBy('naziv')->get();

        return response()->json([
            'data' => $klubovi->map(fn (Klub $klub) => $this->red($klub))->values(),
        ]);
    }

    public function store(KlubStoreRequest $request): JsonResponse
    {
        $klub = Klub::create($request->validated());
        $klub->loadCount('igraci');

        return response()->json([
            'data' => $this->red($klub),
        ], 201);
    }

    public function show(Klub $klub): JsonResponse
    {
        $klub->loadCount('igraci');

        return response()->json([
            'data' => $this->red($klub),
        ]);
    }

    public function update(KlubUpdateRequest $request, Klub $klub): JsonResponse
    {
        $klub->update($request->validated());
        $klub->loadCount('igraci');

        return response()->json([
            'data' => $this->red($klub),
        ]);
    }

    public function destroy(Klub $klub): JsonResponse
    {
        if ($klub->igraci()->exists()) {
            return response()->json([
                'message' => 'Klub ima igrače i ne može da se obriše.',
            ], 422);
        }

        $klub->delete();

        return response()->json(null, 204);
    }

    /**
     * @return array{id: int, naziv: string, grad: string, drzava: string, broj_igraca: int}
     */
    private function red(Klub $klub): array
    {
        return [
            'id' => $klub->id,
            'naziv' => $klub->naziv,
            'grad' => $klub->grad,
            'drzava' => $klub->drzava,
            'broj_igraca' => (int) $klub->igraci_count,
        ];
    }
}
