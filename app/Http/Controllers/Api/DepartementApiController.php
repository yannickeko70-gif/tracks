<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DepartementResource;
use App\Models\Departement;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DepartementApiController extends Controller
{
    public function index()
    {
        $departements = Departement::withCount('filieres')
            ->orderBy('nom_departement')
            ->get();

        return DepartementResource::collection($departements);
    }

    public function show(Departement $departement)
    {
        return new DepartementResource($departement->loadCount('filieres'));
    }

    public function store(Request $request)
    {
        // En cas d'erreur, Laravel répond automatiquement 422 + {"message", "errors"}
        $data = $request->validate($this->regles(), $this->messages(), $this->attributs());

        if ($request->hasFile('logo_departement')) {
            $data['logo_departement'] = $this->stockerLogo(
                $request->file('logo_departement'),
                $data['sigle_departement']
            );
        }

        $departement = Departement::create($data);

        return (new DepartementResource($departement->loadCount('filieres')))
            ->response()
            ->setStatusCode(201); // 201 Created
    }

    public function update(Request $request, Departement $departement)
    {
        $data = $request->validate($this->regles($departement), $this->messages(), $this->attributs());
        $disque = Storage::disk('public');

        if ($request->hasFile('logo_departement')) {
            // Nouveau logo : on supprime l'ancien puis on stocke le nouveau
            if ($departement->logo_departement) {
                $disque->delete($departement->logo_departement);
            }
            $data['logo_departement'] = $this->stockerLogo(
                $request->file('logo_departement'),
                $data['sigle_departement']
            );
        } else {
            unset($data['logo_departement']);

            // Pas de nouveau logo mais le sigle a changé : on renomme le fichier existant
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

        return new DepartementResource($departement->loadCount('filieres'));
    }

    public function destroy(Departement $departement)
    {
        // Clés étrangères : on refuse la suppression si des éléments y sont rattachés (409 Conflict)
        if ($departement->users()->exists()) {
            return response()->json([
                'message' => 'Impossible de supprimer ce département : des utilisateurs y sont rattachés.',
            ], 409);
        }
        if ($departement->filieres()->exists()) {
            return response()->json([
                'message' => 'Impossible de supprimer ce département : des filières y sont rattachées.',
            ], 409);
        }

        $logo = $departement->logo_departement;
        $departement->delete();

        if ($logo) {
            Storage::disk('public')->delete($logo);
        }

        return response()->noContent(); // 204 No Content
    }

    private function stockerLogo(UploadedFile $fichier, string $sigle): string
    {
        $chemin = $this->cheminLogo($sigle, $fichier->extension());

        return $fichier->storeAs(dirname($chemin), basename($chemin), 'public');
    }

    private function cheminLogo(string $sigle, string $extension): string
    {
        $nom = preg_replace('/[^A-Za-z0-9_-]/', '_', trim($sigle));

        return 'logo/' . $nom . '.' . strtolower($extension);
    }

    private function regles(?Departement $departement = null): array
    {
        $sigleObligatoire = $departement?->logo_departement ? 'required' : 'required_with:logo_departement';

        return [
            'nom_departement'         => ['required', 'string', 'max:120'],
            'sigle_departement'       => [
                $sigleObligatoire, 'nullable', 'string', 'max:20',
                Rule::unique('departement', 'sigle_departement')
                    ->ignore($departement?->id_departement, 'id_departement'),
            ],
            'description_departement' => ['nullable', 'string', 'max:255'],
            'logo_departement'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
        ];
    }

    // Messages d'erreur en français (affichés sous les champs du modal)
    private function messages(): array
    {
        return [
            'required'      => 'Le champ :attribute est obligatoire.',
            'required_with' => 'Le :attribute est obligatoire quand un logo est envoyé.',
            'max'           => [
                'string' => 'Le champ :attribute ne doit pas dépasser :max caractères.',
                'file'   => 'Le :attribute ne doit pas dépasser 2 Mo.',
            ],
            'unique'        => 'Ce :attribute est déjà utilisé par un autre département.',
            'image'         => 'Le :attribute doit être une image.',
            'mimes'         => 'Le :attribute doit être au format : :values.',
        ];
    }

    private function attributs(): array
    {
        return [
            'nom_departement'         => 'nom',
            'sigle_departement'       => 'sigle',
            'description_departement' => 'description',
            'logo_departement'        => 'logo',
        ];
    }
}
