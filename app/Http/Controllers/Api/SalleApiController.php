<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Salle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class SalleApiController extends Controller
{
    /**
     * GET /api/salles
     * Filtres facultatifs : ?batiment=Bloc A  et  ?capacite_min=50
     */
    public function index(Request $request): JsonResponse
    {
        $salles = Salle::query()
            ->when($request->filled('batiment'),
                fn ($q) => $q->where('batiment_salle', $request->query('batiment')))
            ->when($request->filled('capacite_min'),
                fn ($q) => $q->where('nbre_place', '>=', (int) $request->query('capacite_min')))
            ->orderBy('libelle_salle')
            ->get();

        return response()->json([
            'total' => $salles->count(),
            'data'  => $salles,
        ]);                                            // 200 OK par défaut
    }

    /**
     * POST /api/salles
     */
    public function store(Request $request): JsonResponse
    {
        $data  = $request->validate($this->regles());
        $salle = Salle::create($data);

        return response()->json([
            'message' => 'Salle créée avec succès.',
            'data'    => $salle,
        ], Response::HTTP_CREATED);                    // 201 Created
    }

    /**
     * GET /api/salles/{salle}
     * Le route model binding renvoie automatiquement 404 si l'id n'existe pas.
     */
    public function show(Salle $salle): JsonResponse
    {
        return response()->json(['data' => $salle]);
    }

    /**
     * PUT|PATCH /api/salles/{salle}
     * PUT   : on envoie la ressource complète  -> champs obligatoires
     * PATCH : on envoie seulement ce qui change -> champs facultatifs ("sometimes")
     */
    public function update(Request $request, Salle $salle): JsonResponse
    {
        $partiel = $request->isMethod('patch');
        $data    = $request->validate($this->regles($salle, $partiel));

        $salle->update($data);

        return response()->json([
            'message' => 'Salle modifiée avec succès.',
            'data'    => $salle->fresh(),
        ]);
    }

    /**
     * DELETE /api/salles/{salle}
     */
    public function destroy(Salle $salle): JsonResponse|Response
    {
        // La FK seance.id_salle est en cascade : supprimer la salle
        // effacerait toutes ses séances. On refuse donc (409 Conflict).
        if ($salle->seances()->exists()) {
            return response()->json([
                'message' => 'Impossible de supprimer cette salle : des séances y sont programmées.',
            ], Response::HTTP_CONFLICT);               // 409 Conflict
        }

        $salle->delete();

        return response()->noContent();                // 204 No Content
    }

    /**
     * Règles de validation communes à la création et à la modification.
     */
    private function regles(?Salle $salle = null, bool $partiel = false): array
    {
        $requis = $partiel ? 'sometimes' : 'required';

        return [
            'libelle_salle'  => [
                $requis, 'string', 'max:120',
                Rule::unique('salle', 'libelle_salle')->ignore($salle?->id_salle, 'id_salle'),
            ],
            'nbre_place'     => ['sometimes', 'integer', 'min:1', 'max:1000'],
            'batiment_salle' => [$requis, 'string', 'max:120'],
        ];
    }
}
