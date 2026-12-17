<?php

namespace Tests\Feature\Api;

use App\Models\Departement;
use App\Models\Filiere;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FiliereApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_liste_des_filieres_avec_leur_departement(): void
    {
        Filiere::factory()->count(2)->create();

        $this->getJson('/api/filieres')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonStructure(['data' => [['code_filiere', 'nom_filiere', 'departement' => ['sigle_departement']]]]);
    }

    public function test_un_etudiant_ne_peut_pas_ajouter_de_filiere(): void
    {
        $this->connecterEnTantQue('etudiant');

        $this->postJson('/api/filieres', [])->assertForbidden();
    }

    public function test_un_responsable_ajoute_une_filiere(): void
    {
        $departement = Departement::factory()->create();
        $this->connecterEnTantQue('responsable');

        $this->postJson('/api/filieres', [
            'code_filiere'   => 'GL',
            'id_departement' => $departement->id_departement,
            'nom_filiere'    => 'Génie Logiciel',
            'duree_filiere'  => 3,
        ])->assertCreated()->assertJsonPath('data.departement.id_departement', $departement->id_departement);

        $this->assertDatabaseHas('filiere', ['code_filiere' => 'GL', 'nom_filiere' => 'Génie Logiciel']);
    }

    public function test_departement_inexistant_refuse(): void
    {
        $this->connecterEnTantQue('admin');

        $this->postJson('/api/filieres', ['code_filiere' => 'GL', 'id_departement' => 999, 'nom_filiere' => 'X'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['id_departement']);
    }

    public function test_code_en_double_refuse(): void
    {
        $existante = Filiere::factory()->create();
        $this->connecterEnTantQue('admin');

        $this->postJson('/api/filieres', [
            'code_filiere'   => $existante->code_filiere,
            'id_departement' => $existante->id_departement,
            'nom_filiere'    => 'Doublon',
        ])->assertUnprocessable()->assertJsonValidationErrors(['code_filiere']);
    }

    public function test_modification_ne_change_pas_le_code(): void
    {
        $filiere = Filiere::factory()->create();
        $this->connecterEnTantQue('admin');

        $this->putJson("/api/filieres/{$filiere->code_filiere}", [
            'code_filiere'   => 'AUTRE', // ignoré : le code n'est pas dans les règles de update
            'id_departement' => $filiere->id_departement,
            'nom_filiere'    => 'Nom modifié',
        ])->assertOk()->assertJsonPath('data.code_filiere', $filiere->code_filiere);

        $this->assertDatabaseHas('filiere', ['code_filiere' => $filiere->code_filiere, 'nom_filiere' => 'Nom modifié']);
    }

    public function test_suppression_d_une_filiere(): void
    {
        $filiere = Filiere::factory()->create();
        $this->connecterEnTantQue('responsable');

        $this->deleteJson("/api/filieres/{$filiere->code_filiere}")->assertNoContent();
        $this->assertDatabaseMissing('filiere', ['code_filiere' => $filiere->code_filiere]);
    }
}
