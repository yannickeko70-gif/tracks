<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Filiere;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FiliereApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filieres = Filiere::with('departement')
            ->when($request->filled('departement'),
                fn ($q) => $q->where('id_departement', $request->query('departement')))
            ->orderBy('nom_filiere')
            ->get();

        return response()->json(['data' => $filieres]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate(array_merge($this->regles(), [
            'code_filiere' => ['required', 'string', 'max:10', 'unique:filiere,code_filiere'],
        ]));

        $filiere = Filiere::create($data);

        return response()->json([
            'message' => 'Filière créée avec succès.',
            'data'    => $filiere,
        ], Response::HTTP_CREATED);
    }

    public function show(Filiere $filiere): JsonResponse
    {
        return response()->json(['data' => $filiere->load(['departement', 'niveaux'])]);
    }

    public function update(Request $request, Filiere $filiere): JsonResponse
    {
        // "missing" : envoyer code_filiere provoque une erreur 422
        $data = $request->validate(array_merge($this->regles($request->isMethod('patch')), [
            'code_filiere' => ['missing'],
        ]));

        $filiere->update($data);

        return response()->json([
            'message' => 'Filière modifiée avec succès.',
            'data'    => $filiere->fresh(),
        ]);
    }

    public function destroy(Filiere $filiere): JsonResponse|Response
    {
        if ($filiere->ues()->exists() || $filiere->evenements()->exists()) {
            return response()->json([
                'message' => 'Impossible de supprimer cette filière : des UE ou des événements y sont rattachés.',
            ], Response::HTTP_CONFLICT);
        }

        $filiere->delete();

        return response()->noContent();
    }

    private function regles(bool $partiel = false): array
    {
        $requis = $partiel ? 'sometimes' : 'required';

        return [
            'nom_filiere'         => [$requis, 'string', 'max:120'],
            'description_filiere' => ['nullable', 'string', 'max:255'],
            'duree_filiere'       => [$requis, 'string', 'max:120'],
            'id_departement'      => [$requis, 'integer', 'exists:departement,id_departement'],
        ];
    }
}
