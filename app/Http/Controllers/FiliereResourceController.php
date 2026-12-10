<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use App\Models\Departement;
use Illuminate\Http\Request;

class FiliereResourceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $filieres = Filiere::orderBy('nom_filiere')->get();
        $departments = Departement::orderBy('nom_departement')->get();
        return view('Administration/filiere', compact('filieres', 'departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validateWithBag('ajout', $this->regles());

        Filiere::create($data);

        return redirect()->route('filiere.index')
            ->with('success', 'Filière ajoutée avec succès.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Filiere $filiere)
    {
        $data = $request->validateWithBag('edition', $this->regles($filiere));

        $filiere->update($data);

        return redirect()->route('filiere.index')
            ->with('success', 'Filière modifiée avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Filiere $filiere)
    {
        // On vérifie si des classes ou étudiants sont rattachés (à adapter selon vos relations)
        // if ($filiere->classes()->exists()) {
        //     return redirect()->route('filiere.index')
        //         ->with('error', 'Impossible de supprimer cette filière : des classes y sont rattachées.');
        // }

        $filiere->delete();

        return redirect()->route('filiere.index')
            ->with('success', 'Filière supprimée avec succès.');
    }

    /**
     * Règles de validation.
     */
    private function regles(?Filiere $filiere = null): array
    {
        return [
            'nom_filiere' => ['required', 'string', 'max:120'],
            'description_filiere' => ['nullable', 'string', 'max:255'],
            'duree_filiere' => ['required', 'string', 'max:120'],
            // ⚠️ TRÈS IMPORTANT : On valide id_departement, pas nom_departement
            'id_departement' => ['required', 'exists:departement,id_departement'],
        ];
    }
}
