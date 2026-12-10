<?php

namespace App\Http\Controllers;

use App\Models\Departement;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class DepartementResourceController extends Controller
{
    public function index()
    {
        $departments = Departement::orderBy('nom_departement')->get();
        return view('Administration/departement', compact('departments'));
    }

    public function store(Request $request)
    {
        // 1. Validation
        $data = $request->validateWithBag('ajout', $this->regles());

        // 2. Upload du logo
        if ($request->hasFile('logo_departement')) {
            $data['logo_departement'] = $this->stockerLogo(
                $request->file('logo_departement'),
                $data['sigle_departement']
            );
        }

        // 3. Enregistrement
        Departement::create($data);

        // 4. Redirection
        return redirect()->route('departement.index')
            ->with('success', 'Département ajouté avec succès.');
    }

    public function update(Request $request, Departement $departement)
    {
        $data = $request->validateWithBag('edition', $this->regles($departement));
        $disque = Storage::disk('public');

        if ($request->hasFile('logo_departement')) {
            if ($departement->logo_departement) {
                $disque->delete($departement->logo_departement);
            }
            $data['logo_departement'] = $this->stockerLogo(
                $request->file('logo_departement'),
                $data['sigle_departement']
            );
        } else {
            unset($data['logo_departement']);
            $ancien = $departement->logo_departement;
            if ($ancien && $disque->exists($ancien)) {
                $nouveau = $this->cheminLogo($data['sigle_departement'], pathinfo($ancien, PATHINFO_EXTENSION));
                if ($nouveau !== $ancien) {
                    $disque->delete($nouveau);
                    $disque->move($ancien, $nouveau);
                    $data['logo_departement'] = $nouveau;
                }
            }
        }

        $departement->update($data);

        return redirect()->route('departement.index')
            ->with('success', 'Département modifié avec succès.');
    }

    public function destroy(Departement $departement)
    {
        if ($departement->users()->exists()) {
            return redirect()->route('departement.index')
                ->with('error', 'Impossible de supprimer ce département : des utilisateurs y sont rattachés.');
        }
        if ($departement->filieres()->exists()) {
            return redirect()->route('departement.index')
                ->with('error', 'Impossible de supprimer ce département : des filières y sont rattachées.');
        }

        $logo = $departement->logo_departement;
        $departement->delete();

        if ($logo) {
            Storage::disk('public')->delete($logo);
        }

        return redirect()->route('departement.index')
            ->with('success', 'Département supprimé avec succès.');
    }

    private function cheminLogo(string $sigle, string $extension): string
    {
        $nom = preg_replace('/[^A-Za-z0-9_-]/', '_', trim($sigle));
        if ($nom === '' || $nom === null) {
            $nom = 'logo_' . uniqid();
        }
        return 'logo/' . $nom . '.' . strtolower($extension);
    }

    private function stockerLogo(UploadedFile $fichier, string $sigle): string
    {
        $chemin = $this->cheminLogo($sigle, $fichier->getClientOriginalExtension());
        return $fichier->storeAs(dirname($chemin), basename($chemin), 'public');
    }

    private function regles(?Departement $departement = null): array
    {
        return [
            'nom_departement' => ['required', 'string', 'max:120'],
            'sigle_departement' => [
                'required',
                'string',
                'max:20',
                Rule::unique('departement', 'sigle_departement')
                    ->ignore($departement?->id_departement, 'id_departement'),
            ],
            'description_departement' => ['nullable', 'string', 'max:255'],
            'logo_departement' => ['nullable', 'image', 'mimes:jpeg,png,gif,webp', 'max:2048'],
        ];
    }
}
