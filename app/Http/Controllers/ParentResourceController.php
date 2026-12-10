<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Departement;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class ParentResourceController extends Controller
{
    public function index()
    {
        // Remplacer par la vraie condition de rôle si vous avez une table 'roles'
        // Exemple : User::whereHas('role', function($q) { $q->where('libelle', 'parent'); })->get();
        $parents = User::orderBy('name_user')->get();
        $departements = Departement::orderBy('nom_departement')->get();
        return view('Utilisateur/parent', compact('parents', 'departements'));
    }

    public function store(Request $request)
    {
        $data = $request->validateWithBag('ajout', $this->regles());

        // Hachage du mot de passe
        $data['password'] = Hash::make($data['password']);

        // Attribution du rôle (à adapter selon votre BDD : id_role ou autre)
        // $data['id_role'] = 3; // Exemple : 3 = Parent

        User::create($data);

        return redirect()->route('parent.index')->with('success', 'Parent ajouté avec succès.');
    }

    public function update(Request $request, User $parent)
    {
        $data = $request->validateWithBag('edition', $this->regles($parent));

        // On ne met à jour le mot de passe que s'il est fourni
        if ($request->filled('password')) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $parent->update($data);

        return redirect()->route('parent.index')->with('success', 'Parent modifié avec succès.');
    }

    public function destroy(User $parent)
    {
        $parent->delete();
        return redirect()->route('parent.index')->with('success', 'Parent supprimé avec succès.');
    }

    private function regles(?User $parent = null): array
    {
        return [
            'name_user'      => ['required', 'string', 'max:255'],
            'last_name_user' => ['nullable', 'string', 'max:255'],
            'email'          => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($parent?->id_user, 'id_user')],
            'matricule'      => ['required', 'string', 'max:255', Rule::unique('users', 'matricule')->ignore($parent?->id_user, 'id_user')],
            'phone_number'   => ['required', 'string', 'max:255'],
            'date_of_birth'  => ['required', 'date'],
            'sexe'           => ['required', 'string', 'max:255'],
            'password'       => [$parent ? 'nullable' : 'required', 'string', 'min:8'],
            'id_departement' => ['required', 'integer', 'exists:departement,id_departement'],
        ];
    }
}
