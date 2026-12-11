<?php

namespace Database\Seeders;

use App\Models\Departement;
use App\Models\User;
use Illuminate\Database\Seeder;

class UtilisateurTestSeeder extends Seeder
{
    public function run(): void
    {
        // Un utilisateur doit appartenir à un département (clé étrangère obligatoire)
        $departement = Departement::firstOrCreate(
            ['sigle_departement' => 'GI'],
            ['nom_departement' => 'Génie Informatique']
        );

        // updateOrCreate : relancer le seeder ne crée pas de doublon
        User::updateOrCreate(
            ['email' => 'admin@tracks.cm'],
            [
                'name_user'      => 'Admin',
                'last_name_user' => 'Tracks',
                'matricule'      => 'ADM001',
                'phone_number'   => '+237600000000',
                'date_of_birth'  => '1990-01-01',
                'sexe'           => 'M',
                'password'       => 'password123', // haché automatiquement grâce au cast 'hashed'
                'id_departement' => $departement->id_departement,
            ]
        );
    }
}
