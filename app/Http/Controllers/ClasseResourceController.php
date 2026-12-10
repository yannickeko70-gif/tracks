<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Niveau;
use Illuminate\Http\Request;

class ClasseResourceController extends Controller
{
    public function index()
    {
        $classes = Classe::orderBy('code_classe')->get();
        $niveaux = Niveau::orderBy('libelle_niveau')->get();
        return view('Administration/classe', compact('classes', 'niveaux'));
    }

    public function store(Request $request)
    {
        $data = $request->validateWithBag('ajout', $this->regles());
        Classe::create($data);
        return redirect()->route('classe.index')->with('success', 'Classe ajoutée.');
    }

    public function update(Request $request, Classe $classe)
    {
        $data = $request->validateWithBag('edition', $this->regles($classe));
        $classe->update($data);
        return redirect()->route('classe.index')->with('success', 'Classe modifiée.');
    }

    public function destroy(Classe $classe)
    {
        $classe->delete();
        return redirect()->route('classe.index')->with('success', 'Classe supprimée.');
    }

    private function regles(?Classe $classe = null): array
    {
        return [
            // Ajout de la validation pour code_classe lors de la création
            'code_classe' => [$classe ? 'nullable' : 'required', 'string', 'max:50', 'unique:classe,code_classe'],
            'nb_etudiant' => ['required', 'integer', 'min:1', 'max:40'],
            'id_niveau'   => ['required', 'integer', 'exists:niveau,id_niveau'],
        ];
    }
}
