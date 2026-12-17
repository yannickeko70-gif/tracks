<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Rôles de l'application et leurs permissions.
     * firstOrCreate : relancer le seeder ne crée pas de doublon.
     */
    public function run(): void
    {
        $matrice = [
            'admin'       => ['gerer-departements', 'gerer-filieres', 'gerer-niveaux', 'gerer-classes'],
            'responsable' => ['gerer-filieres', 'gerer-niveaux', 'gerer-classes'],
            'enseignant'  => [],
            'etudiant'    => [],
        ];

        foreach ($matrice as $libelleRole => $permissions) {
            $role = Role::firstOrCreate(['libelle_role' => $libelleRole]);

            $ids = collect($permissions)
                ->map(fn ($p) => Permission::firstOrCreate(['libelle_permission' => $p])->id_permission);

            $role->permissions()->sync($ids); // table role_permission
        }
    }
}
