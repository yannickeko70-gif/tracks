<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Permission;

class RolePermissionResourceController extends Controller
{
    public function index()
    {
        $roles = Role::orderBy('libelle')->get();
        $permissions = Permission::orderBy('libelle_permission')->get();
        return view('Utilisateur/rolePermission', compact('roles', 'permissions'));
    }

    public function store(Request $request)
    {
        $type = $request->input('type');

        if ($type === 'role') {
            $data = $request->validateWithBag('ajout', ['libelle' => 'required|string|max:255']);
            Role::create($data);
            return redirect()->route('rolePermission.index')->with('success', 'Rôle ajouté.');
        } elseif ($type === 'permission') {
            $data = $request->validateWithBag('ajout', ['libelle_permission' => 'required|string|max:255']);
            Permission::create($data);
            return redirect()->route('rolePermission.index')->with('success', 'Permission ajoutée.');
        }
        return back()->with('error', 'Type inconnu.');
    }

    public function update(Request $request, $id)
    {
        $type = $request->input('type');

        if ($type === 'role') {
            $role = Role::findOrFail($id);
            $data = $request->validateWithBag('edition', ['libelle' => 'required|string|max:255']);
            $role->update($data);
        } elseif ($type === 'permission') {
            $permission = Permission::findOrFail($id);
            $data = $request->validateWithBag('edition', ['libelle_permission' => 'required|string|max:255']);
            $permission->update($data);
        }

        return redirect()->route('rolePermission.index')->with('success', 'Modifié avec succès.');
    }

    public function destroy(Request $request, $id)
    {
        $type = $request->input('type');

        if ($type === 'role') {
            Role::findOrFail($id)->delete();
        } elseif ($type === 'permission') {
            Permission::findOrFail($id)->delete();
        }

        return redirect()->route('rolePermission.index')->with('success', 'Supprimé avec succès.');
    }
}
