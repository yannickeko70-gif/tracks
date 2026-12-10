<?php

namespace App\Http\Controllers;

use App\Models\Departement;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserResourceController extends Controller
{
    public function index()
    {
        $users        = User::with(['departement', 'roles'])->orderBy('name_user')->get();
        $departements = Departement::orderBy('nom_departement')->get();
        $roles        = Role::orderBy('libelle')->get();

        return view('Administration/user', compact('users', 'departements', 'roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validateWithBag('ajout', array_merge($this->regles(), [
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]));

        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);
        $user->roles()->sync($data['roles'] ?? []);

        return redirect()->route('users.index')
            ->with('success', 'Utilisateur ajouté avec succès.');
    }

    public function show(User $user)
    {
        $user->load(['departement', 'roles', 'inscriptions.classe', 'inscriptions.annee_academique']);

        return view('Administration/user_show', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validateWithBag('edition', array_merge($this->regles($user), [
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]));

        // Mot de passe vide : on garde l'ancien
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);
        $user->roles()->sync($data['roles'] ?? []);

        return redirect()->route('users.index')
            ->with('success', 'Utilisateur modifié avec succès.');
    }

    public function destroy(User $user)
    {
        // Les clés étrangères sont en cascade : on refuse la suppression
        if ($user->inscriptions()->exists() || $user->seances()->exists()) {
            return redirect()->route('users.index')
                ->with('error', 'Impossible de supprimer cet utilisateur : des inscriptions ou des séances y sont rattachées.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }

    private function regles(?User $user = null): array
    {
        return [
            'name_user'      => ['required', 'string', 'max:120'],
            'last_name_user' => ['nullable', 'string', 'max:120'],
            'email'          => ['required', 'email', 'max:190',
                                 Rule::unique('users', 'email')->ignore($user?->id_user, 'id_user')],
            'matricule'      => ['required', 'string', 'max:30',
                                 Rule::unique('users', 'matricule')->ignore($user?->id_user, 'id_user')],
            'phone_number'   => ['required', 'string', 'max:20'],
            'date_of_birth'  => ['required', 'date', 'before:today'],
            'sexe'           => ['required', Rule::in(['M', 'F'])],
            'id_departement' => ['required', 'integer', 'exists:departement,id_departement'],
            'roles'          => ['nullable', 'array'],
            'roles.*'        => ['integer', 'exists:role,id_role'],
        ];
    }
}
