<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FiliereResource;
use App\Models\Filiere;
use Illuminate\Http\Request;

class FiliereApiController extends Controller
{
    use MessagesValidation;

    public function index()
    {
        return FiliereResource::collection(
            Filiere::with('departement')->orderBy('nom_filiere')->get()
        );
    }

    public function show(Filiere $filiere)
    {
        return new FiliereResource($filiere->load('departement'));
    }

    public function store(Request $request)
    {
        // Le code (clé primaire) n'est saisi qu'à la création
        $data = $request->validate(array_merge([
            'code_filiere' => ['required', 'string', 'max:10', 'unique:filiere,code_filiere'],
        ], $this->regles()), $this->messages(), $this->attributs());

        $filiere = Filiere::create($data);

        return (new FiliereResource($filiere->load('departement')))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, Filiere $filiere)
    {
        // code_filiere absent des règles : il est ignoré même s'il est envoyé
        $data = $request->validate($this->regles(), $this->messages(), $this->attributs());

        $filiere->update($data);

        return new FiliereResource($filiere->load('departement'));
    }

    public function destroy(Filiere $filiere)
    {
        // Les tables ue et evenement sont en cascade : on refuse pour ne rien effacer par accident
        if ($filiere->ues()->exists() || $filiere->evenements()->exists()) {
            return response()->json([
                'message' => 'Impossible de supprimer cette filière : des UE ou des événements y sont rattachés.',
            ], 409);
        }

        $filiere->delete(); // les liens filiere_niveau partent en cascade

        return response()->noContent();
    }

    private function regles(): array
    {
        return [
            'id_departement'      => ['required', 'integer', 'exists:departement,id_departement'],
            'nom_filiere'         => ['required', 'string', 'max:120'],
            'description_filiere' => ['nullable', 'string', 'max:255'],
            'duree_filiere'       => ['nullable', 'integer', 'min:1', 'max:10'],
        ];
    }

    private function attributs(): array
    {
        return [
            'code_filiere'        => 'code',
            'id_departement'      => 'département',
            'nom_filiere'         => 'nom',
            'description_filiere' => 'description',
            'duree_filiere'       => 'durée',
        ];
    }
}
