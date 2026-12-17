<?php

namespace Tests\Feature\Api;

use App\Models\Classe;
use App\Models\Niveau;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClasseApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_liste_des_classes_avec_leur_niveau(): void
    {
        Classe::factory()->count(3)->create();

        $this->getJson('/api/classes')
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure(['data' => [['code_classe', 'nbre_etudiant', 'niveau' => ['libelle_niveau']]]]);
    }

    public function test_affichage_d_une_classe_par_son_code(): void
    {
        $classe = Classe::factory()->create(['code_classe' => 'GL-L1A']);

        // vérifie aussi le paramètre de route {classe} (et non {class})
        $this->getJson('/api/classes/GL-L1A')->assertOk()->assertJsonPath('data.code_classe', 'GL-L1A');
    }

    public function test_un_enseignant_ne_peut_pas_creer_de_classe(): void
    {
        $this->connecterEnTantQue('enseignant');

        $this->postJson('/api/classes', [])->assertForbidden();
    }

    public function test_un_responsable_cree_une_classe(): void
    {
        $niveau = Niveau::factory()->create();
        $this->connecterEnTantQue('responsable');

        $this->postJson('/api/classes', [
            'code_classe'   => 'GL-L1A',
            'id_niveau'     => $niveau->id_niveau,
            'nbre_etudiant' => 30,
        ])->assertCreated()->assertJsonPath('data.niveau.id_niveau', $niveau->id_niveau);

        $this->assertDatabaseHas('classe', ['code_classe' => 'GL-L1A', 'nbre_etudiant' => 30]);
    }

    public function test_effectif_invalide_refuse(): void
    {
        $niveau = Niveau::factory()->create();
        $this->connecterEnTantQue('admin');

        $this->postJson('/api/classes', ['code_classe' => 'X1', 'id_niveau' => $niveau->id_niveau, 'nbre_etudiant' => 0])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nbre_etudiant']);
    }

    public function test_modification_de_l_effectif(): void
    {
        $classe = Classe::factory()->create();
        $this->connecterEnTantQue('admin');

        $this->putJson("/api/classes/{$classe->code_classe}", [
            'id_niveau'     => $classe->id_niveau,
            'nbre_etudiant' => 42,
        ])->assertOk()->assertJsonPath('data.nbre_etudiant', 42);
    }

    public function test_suppression_d_une_classe(): void
    {
        $classe = Classe::factory()->create();
        $this->connecterEnTantQue('admin');

        $this->deleteJson("/api/classes/{$classe->code_classe}")->assertNoContent();
        $this->assertDatabaseMissing('classe', ['code_classe' => $classe->code_classe]);
    }
}
