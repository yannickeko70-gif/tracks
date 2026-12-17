<?php

namespace Tests\Feature\Api;

use App\Models\Classe;
use App\Models\Filiere;
use App\Models\Niveau;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NiveauApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_liste_des_niveaux_avec_filieres_et_nombre_de_classes(): void
    {
        $niveau = Niveau::factory()->create();
        $niveau->filieres()->attach(Filiere::factory()->create()->code_filiere);
        Classe::factory()->count(2)->create(['id_niveau' => $niveau->id_niveau]);

        $this->getJson('/api/niveaux')
            ->assertOk()
            ->assertJsonPath('data.0.classes_count', 2)
            ->assertJsonCount(1, 'data.0.filieres');
    }

    public function test_ajout_d_un_niveau_avec_ses_filieres(): void
    {
        $filieres = Filiere::factory()->count(2)->create();
        $this->connecterEnTantQue('responsable');

        $this->postJson('/api/niveaux', [
            'libelle_niveau' => 'Licence 1',
            'filieres'       => $filieres->pluck('code_filiere')->all(),
        ])->assertCreated()->assertJsonCount(2, 'data.filieres');

        // la table pivot filiere_niveau contient les deux liens
        $this->assertDatabaseCount('filiere_niveau', 2);
    }

    public function test_modification_synchronise_les_filieres(): void
    {
        [$f1, $f2] = Filiere::factory()->count(2)->create();
        $niveau = Niveau::factory()->create();
        $niveau->filieres()->attach([$f1->code_filiere, $f2->code_filiere]);
        $this->connecterEnTantQue('admin');

        // on ne garde que la première filière
        $this->putJson("/api/niveaux/{$niveau->id_niveau}", [
            'libelle_niveau' => $niveau->libelle_niveau,
            'filieres'       => [$f1->code_filiere],
        ])->assertOk();

        $this->assertDatabaseHas('filiere_niveau', ['id_niveau' => $niveau->id_niveau, 'code_filiere' => $f1->code_filiere]);
        $this->assertDatabaseMissing('filiere_niveau', ['id_niveau' => $niveau->id_niveau, 'code_filiere' => $f2->code_filiere]);
    }

    public function test_libelle_en_double_refuse(): void
    {
        Niveau::factory()->create(['libelle_niveau' => 'Master 1']);
        $this->connecterEnTantQue('admin');

        $this->postJson('/api/niveaux', ['libelle_niveau' => 'Master 1'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['libelle_niveau']);
    }

    public function test_suppression_refusee_si_des_classes_existent(): void
    {
        $classe = Classe::factory()->create();
        $this->connecterEnTantQue('admin');

        $this->deleteJson("/api/niveaux/{$classe->id_niveau}")->assertStatus(409);
    }
}
