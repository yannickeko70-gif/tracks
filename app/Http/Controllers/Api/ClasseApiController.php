<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ClasseResource;
use App\Models\Classe;
use Illuminate\Http\Request;

class ClasseApiController extends Controller
{
    use MessagesValidation;

    public function index()
    {
        return ClasseResource::collection(
            Classe::with('niveau')->orderBy('code_classe')->get()
        );
    }

    public function show(Classe $classe)
    {
        return new ClasseResource($classe->load('niveau'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(array_merge([
            'code_classe' => ['required', 'string', 'max:10', 'unique:classe,code_classe'],
        ], $this->regles()), $this->messages(), $this->attributs());

        $classe = Classe::create($data); // nécessite 'code_classe' dans $fillable (9.1)

        return (new ClasseResource($classe->load('niveau')))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, Classe $classe)
    {
        $data = $request->validate($this->regles(), $this->messages(), $this->attributs());

        $classe->update($data);

        return new ClasseResource($classe->load('niveau'));
    }

    public function destroy(Classe $classe)
    {
        // Les tables inscription et edt sont en cascade : on refuse pour ne rien effacer par accident
        if ($classe->inscriptions()->exists() || $classe->edts()->exists()) {
            return response()->json([
                'message' => 'Impossible de supprimer cette classe : des inscriptions ou des emplois du temps y sont rattachés.',
            ], 409);
        }

        $classe->delete();

        return response()->noContent();
    }

    private function regles(): array
    {
        return [
            'id_niveau'     => ['required', 'integer', 'exists:niveau,id_niveau'],
            'nbre_etudiant' => ['required', 'integer', 'min:1', 'max:500'],
        ];
    }

    private function attributs(): array
    {
        return [
            'code_classe'   => 'code',
            'id_niveau'     => 'niveau',
            'nbre_etudiant' => 'effectif',
        ];
    }
}
