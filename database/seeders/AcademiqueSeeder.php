<?php

namespace Database\Seeders;

use App\Models\Classe;
use App\Models\Departement;
use App\Models\Filiere;
use App\Models\Niveau;
use Illuminate\Database\Seeder;

/**
 * Données réalistes : départements, filières, niveaux et classes.
 * On écrit les valeurs à la main (et non avec des factories) pour avoir
 * des noms lisibles pendant les démonstrations.
 */
class AcademiqueSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Départements
        $gi  = Departement::firstOrCreate(['sigle_departement' => 'GI'], ['nom_departement' => 'Génie Informatique']);
        $get = Departement::firstOrCreate(['sigle_departement' => 'GET'], ['nom_departement' => 'Génie Électrique et Télécommunications']);
        $gc  = Departement::firstOrCreate(['sigle_departement' => 'GC'], ['nom_departement' => 'Génie Civil']);

        // 2. Filières (clé primaire = code)
        $filieres = [
            ['GL',  $gi,  'Génie Logiciel', 3],
            ['RS',  $gi,  'Réseaux et Sécurité', 3],
            ['IA',  $gi,  'Intelligence Artificielle', 2],
            ['TEL', $get, 'Télécommunications', 3],
            ['BTP', $gc,  'Bâtiment et Travaux Publics', 3],
        ];
        foreach ($filieres as [$code, $departement, $nom, $duree]) {
            Filiere::firstOrCreate(
                ['code_filiere' => $code],
                ['id_departement' => $departement->id_departement, 'nom_filiere' => $nom, 'duree_filiere' => $duree]
            );
        }

        // 3. Niveaux + filières où ils existent (table filiere_niveau)
        $niveaux = [
            'Licence 1' => ['GL', 'RS', 'TEL', 'BTP'],
            'Licence 2' => ['GL', 'RS', 'TEL', 'BTP'],
            'Licence 3' => ['GL', 'RS', 'TEL', 'BTP'],
            'Master 1'  => ['GL', 'IA'],
            'Master 2'  => ['GL', 'IA'],
        ];
        foreach ($niveaux as $libelle => $codes) {
            $niveau = Niveau::firstOrCreate(['libelle_niveau' => $libelle]);
            $niveau->filieres()->sync($codes);
        }

        // 4. Classes (2 par niveau de licence, 1 par niveau de master)
        $classes = [
            'L1-A' => 'Licence 1', 'L1-B' => 'Licence 1',
            'L2-A' => 'Licence 2', 'L2-B' => 'Licence 2',
            'L3-A' => 'Licence 3', 'L3-B' => 'Licence 3',
            'M1-A' => 'Master 1',  'M2-A' => 'Master 2',
        ];
        foreach ($classes as $code => $libelleNiveau) {
            Classe::firstOrCreate(
                ['code_classe' => $code],
                [
                    'id_niveau'     => Niveau::where('libelle_niveau', $libelleNiveau)->value('id_niveau'),
                    'nbre_etudiant' => fake()->numberBetween(20, 60),
                ]
            );
        }
    }
}
