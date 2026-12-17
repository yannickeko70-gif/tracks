<?php

namespace Database\Seeders;

use App\Models\Departement;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Un compte par rôle (mot de passe : password123) + 20 étudiants générés.
 */
class UtilisateurSeeder extends Seeder
{
    public function run(): void
    {
        $gi = Departement::where('sigle_departement', 'GI')->firstOrFail();

        $comptes = [
            ['admin@tracks.cm',       'Admin',       'ADM001', 'admin'],
            ['responsable@tracks.cm', 'Responsable', 'RES001', 'responsable'],
            ['enseignant@tracks.cm',  'Enseignant',  'ENS001', 'enseignant'],
            ['etudiant@tracks.cm',    'Étudiant',    'ETU001', 'etudiant'],
        ];

        foreach ($comptes as [$email, $nom, $matricule, $libelleRole]) {
            $user = User::updateOrCreate(['email' => $email], [
                'name_user'      => $nom,
                'last_name_user' => 'Tracks',
                'matricule'      => $matricule,
                'phone_number'   => '+237600000000',
                'date_of_birth'  => '1995-01-01',
                'sexe'           => 'M',
                'password'       => 'password123', // haché par le cast 'hashed'
                'id_departement' => $gi->id_departement,
            ]);

            $role = Role::where('libelle_role', $libelleRole)->firstOrFail();
            $user->roles()->syncWithoutDetaching([$role->id_role]);
        }

        // 20 étudiants fictifs, rattachés au département GI
        User::factory()
            ->count(20)
            ->avecRole('etudiant')
            ->create(['id_departement' => $gi->id_departement]);
    }
}
