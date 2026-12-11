<?php

namespace App\Http\Controllers;

use App\Models\Niveau;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;

class NiveauResourceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $niveaux = Niveau::orderBy('libelle_niveau')->get();
        return view('Administration/niveau', compact('niveaux'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validation des donnees
        $data = $request->validateWithBag('ajout', $this->regles());

        // enregistrement
        Niveau::create($data);

        // redirection de la page
        return redirect()->route('niveau.index')
            ->with('success', 'Niveau ajouté avec succès.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Niveau $niveau)
    {
        // validation des donnees
        $data = $request->validateWithBag('edition', $this->regles($niveau));

        // mise à jour
        $niveau->update($data);

        // redirection
        return redirect()->route('niveau.index')
            ->with('success', 'Niveau modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Niveau $niveau)
    {
        // Optionnel : Vérifier si des classes sont rattachées à ce niveau avant de supprimer
        // if ($niveau->classes()->exists()) {
        //     return redirect()->route('niveau.index')
        //         ->with('error', 'Impossible de supprimer ce niveau : des classes y sont rattachées.');
        // }

        $niveau->delete();

        return redirect()->route('niveau.index')
            ->with('success', 'Niveau supprimé avec succès.');
    }

    /**
     * Ce sont les règles de validation pour la création et la modification d'un niveau.
     */
    private function regles(?Niveau $niveau = null): array
    {
        return [
            'libelle_niveau' => ['required', 'string', 'max:120'],
        ];
    }
}
