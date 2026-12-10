<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Departement;
use Illuminate\Support\Facades\Hash;

class EtudiantResourceController extends Controller
{
    public function index()
    {
        $etudiants = User::orderBy('name_user')->get();
        $departements = Departement::orderBy('nom_departement')->get();
        return view('Utilisateur/etudiant', compact('etudiants', 'departements'));
    }

    public function store(Request $request)
    {
        $data = $request->validateWithBag('ajout', $this->regles());
        $data['password'] = Hash::make($data['password']);
        User::create($data);
        return redirect()->route('etudiant.index')->with('success', 'Étudiant ajouté.');
    }

    public function update(Request $request, User $etudiant)
    {
        $data = $request->validateWithBag('edition', $this->regles($etudiant));
        if ($request->filled('password')) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $etudiant->update($data);
        return redirect()->route('etudiant.index')->with('success', 'Étudiant modifié.');
    }

    public function destroy(User $etudiant)
    {
        $etudiant->delete();
        return redirect()->route('etudiant.index')->with('success', 'Étudiant supprimé.');
    }

    private function regles(?User $etudiant = null): array
    {
        return [
            'name_user'      => ['required', 'string', 'max:255'],
            'last_name_user' => ['nullable', 'string', 'max:255'],
            'email'          => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($etudiant?->id_user, 'id_user')],
            'matricule'      => ['required', 'string', 'max:255', Rule::unique('users', 'matricule')->ignore($etudiant?->id_user, 'id_user')],
            'phone_number'   => ['required', 'string', 'max:255'],
            'date_of_birth'  => ['required', 'date'],
            'sexe'           => ['required', 'string', 'max:255'],
            'password'       => [$etudiant ? 'nullable' : 'required', 'string', 'min:8'],
            'id_departement' => ['required', 'integer', 'exists:departement,id_departement'],
        ];
    }
}
