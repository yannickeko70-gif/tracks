<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Departement;
use Illuminate\Support\Facades\Hash;

class ResponsableAcademiqueResourceController extends Controller
{
    public function index()
    {
        $responsables = User::orderBy('name_user')->get();
        $departements = Departement::orderBy('nom_departement')->get();
        return view('Utilisateur/responsableAcademique', compact('responsables', 'departements'));
    }

    public function store(Request $request)
    {
        $data = $request->validateWithBag('ajout', $this->regles());
        $data['password'] = Hash::make($data['password']);
        User::create($data);
        return redirect()->route('responsableAcademique.index')->with('success', 'Responsable ajouté.');
    }

    public function update(Request $request, User $responsableAcademique)
    {
        $data = $request->validateWithBag('edition', $this->regles($responsableAcademique));
        if ($request->filled('password')) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $responsableAcademique->update($data);
        return redirect()->route('responsableAcademique.index')->with('success', 'Responsable modifié.');
    }

    public function destroy(User $responsableAcademique)
    {
        $responsableAcademique->delete();
        return redirect()->route('responsableAcademique.index')->with('success', 'Responsable supprimé.');
    }

    private function regles(?User $responsable = null): array
    {
        return [
            'name_user'      => ['required', 'string', 'max:255'],
            'last_name_user' => ['nullable', 'string', 'max:255'],
            'email'          => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($responsable?->id_user, 'id_user')],
            'matricule'      => ['required', 'string', 'max:255', Rule::unique('users', 'matricule')->ignore($responsable?->id_user, 'id_user')],
            'phone_number'   => ['required', 'string', 'max:255'],
            'date_of_birth'  => ['required', 'date'],
            'sexe'           => ['required', 'string', 'max:255'],
            'password'       => [$responsable ? 'nullable' : 'required', 'string', 'min:8'],
            'id_departement' => ['required', 'integer', 'exists:departement,id_departement'],
        ];
    }
}
