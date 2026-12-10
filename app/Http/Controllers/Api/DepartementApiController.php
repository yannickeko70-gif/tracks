<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Departement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DepartementApiController extends Controller
{
    public function index(): JsonResponse
    {
        $departements = Departement::withCount(['filieres', 'users'])
            ->orderBy('nom_departement')
            ->get();

        return response()->json(['data' => $departements]);
    }

    public function show(Departement $departement): JsonResponse
    {
        $departement->load('filieres:code_filiere,id_departement,nom_filiere');

        return response()->json(['data' => $departement]);
    }

    public function store(Request $request): JsonResponse
    {
        $data        = $request->validate($this->regles());
        $departement = Departement::create($data);

        return response()->json([
            'message' => 'Département créé avec succès.',
            'data'    => $departement,
        ], Response::HTTP_CREATED);
    }

    public function update(Request $request, Departement $departement): JsonResponse
    {
        $partiel = $request->isMethod('patch');
        $data    = $request->validate($this->regles($departement, $partiel));

        $departement->update($data);

        return response()->json([
            'message' => 'Département modifié avec succès.',
            'data'    => $departement->fresh(),
        ]);
    }

    public function destroy(Departement $departement): JsonResponse|Response
    {
        if ($departement->users()->exists()) {
            return response()->json([
                'message' => 'Impossible de supprimer ce département : des utilisateurs y sont rattachés.',
            ], Response::HTTP_CONFLICT);
        }

        if ($departement->filieres()->exists()) {
            return response()->json([
                'message' => 'Impossible de supprimer ce département : des filières y sont rattachées.',
            ], Response::HTTP_CONFLICT);
        }

        $logo = $departement->logo_departement;
        $departement->delete();

        if ($logo) {
            Storage::disk('public')->delete($logo);
        }

        return response()->noContent();
    }

    private function regles(?Departement $departement = null, bool $partiel = false): array
    {
        return [
            'nom_departement'         => [$partiel ? 'sometimes' : 'required', 'string', 'max:120'],
            'sigle_departement'       => [
                'nullable', 'string', 'max:20',
                Rule::unique('departement', 'sigle_departement')
                    ->ignore($departement?->id_departement, 'id_departement'),
            ],
            'description_departement' => ['nullable', 'string', 'max:255'],
        ];
    }
}
