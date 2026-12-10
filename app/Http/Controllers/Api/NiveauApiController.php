<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Niveau;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class NiveauApiController extends Controller
{
    public function index(): JsonResponse
    {
        $niveaux = Niveau::with('filieres')->orderBy('libelle_niveau')->get();

        return response()->json(['data' => $niveaux]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate($this->regles());

        $niveau = Niveau::create($data);
        $niveau->filieres()->sync($data['filieres']);

        return response()->json([
            'message' => 'Niveau créé avec succès.',
            'data'    => $niveau->load('filieres'),
        ], Response::HTTP_CREATED);
    }

    public function show(Niveau $niveau): JsonResponse
    {
        return response()->json([
            'data' => $niveau->load('filieres')->loadCount('classes'),
        ]);
    }

    public function update(Request $request, Niveau $niveau): JsonResponse
    {
        $data = $request->validate($this->regles($request->isMethod('patch')));

        $niveau->update($data);

        if (isset($data['filieres'])) {
            $niveau->filieres()->sync($data['filieres']);
        }

        return response()->json([
            'message' => 'Niveau modifié avec succès.',
            'data'    => $niveau->load('filieres'),
        ]);
    }

    public function destroy(Niveau $niveau): JsonResponse|Response
    {
        if ($niveau->classes()->exists() || $niveau->evenements()->exists()) {
            return response()->json([
                'message' => 'Impossible de supprimer ce niveau : des classes ou des événements y sont rattachés.',
            ], Response::HTTP_CONFLICT);
        }

        $niveau->delete();

        return response()->noContent();
    }

    private function regles(bool $partiel = false): array
    {
        $requis = $partiel ? 'sometimes' : 'required';

        return [
            'libelle_niveau' => [$requis, 'string', 'max:120'],
            'filieres'       => [$requis, 'array', 'min:1'],
            'filieres.*'     => ['string', 'distinct', 'exists:filiere,code_filiere'],
        ];
    }
}
