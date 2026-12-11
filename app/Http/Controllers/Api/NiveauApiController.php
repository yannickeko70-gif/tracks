<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NiveauResource;
use App\Models\Niveau;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NiveauApiController extends Controller
{
    use MessagesValidation;

    public function index()
    {
        return NiveauResource::collection(
            Niveau::with('filieres')->withCount('classes')->orderBy('libelle_niveau')->get()
        );
    }

    public function show(Niveau $niveau)
    {
        return new NiveauResource($niveau->load('filieres')->loadCount('classes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->regles(), $this->messages(), $this->attributs());

        $niveau = Niveau::create($data);
        // Filières dans lesquelles ce niveau existe (table pivot filiere_niveau)
        $niveau->filieres()->sync($data['filieres'] ?? []);

        return (new NiveauResource($niveau->load('filieres')->loadCount('classes')))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, Niveau $niveau)
    {
        $data = $request->validate($this->regles($niveau), $this->messages(), $this->attributs());

        $niveau->update($data);
        $niveau->filieres()->sync($data['filieres'] ?? []); // ajoute / retire les liens

        return new NiveauResource($niveau->load('filieres')->loadCount('classes'));
    }

    public function destroy(Niveau $niveau)
    {
        if ($niveau->classes()->exists() || $niveau->evenements()->exists()) {
            return response()->json([
                'message' => 'Impossible de supprimer ce niveau : des classes ou des événements y sont rattachés.',
            ], 409);
        }

        $niveau->delete(); // les liens filiere_niveau partent en cascade

        return response()->noContent();
    }

    private function regles(?Niveau $niveau = null): array
    {
        return [
            'libelle_niveau' => [
                'required', 'string', 'max:120',
                Rule::unique('niveau', 'libelle_niveau')->ignore($niveau?->id_niveau, 'id_niveau'),
            ],
            'filieres'   => ['nullable', 'array'],
            'filieres.*' => ['string', 'exists:filiere,code_filiere'],
        ];
    }

    private function attributs(): array
    {
        return [
            'libelle_niveau' => 'libellé',
            'filieres'       => 'filières',
            'filieres.*'     => 'filière',
        ];
    }
}
