<?php

namespace Tests\Feature\Api;

use App\Models\Departement;
use App\Models\Filiere;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DepartementApiTest extends TestCase
{
    use RefreshDatabase;

    // ---------- Lecture (publique) ----------

    public function test_liste_des_departements_sans_connexion(): void
    {
        Departement::factory()->count(3)->create();

        $this->getJson('/api/departements')
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure(['data' => [['id_departement', 'nom_departement', 'sigle_departement', 'filieres_count']]]);
    }

    public function test_affichage_d_un_departement(): void
    {
        $departement = Departement::factory()->create(['nom_departement' => 'Génie Informatique']);

        $this->getJson("/api/departements/{$departement->id_departement}")
            ->assertOk()
            ->assertJsonPath('data.nom_departement', 'Génie Informatique');
    }

    public function test_departement_inexistant_renvoie_404(): void
    {
        $this->getJson('/api/departements/999')->assertNotFound();
    }

    // ---------- Sécurité ----------

    public function test_ajout_sans_connexion_renvoie_401(): void
    {
        $this->postJson('/api/departements', ['nom_departement' => 'Test'])->assertUnauthorized();
        $this->assertDatabaseCount('departement', 0);
    }

    public function test_ajout_par_un_responsable_renvoie_403(): void
    {
        $this->connecterEnTantQue('responsable');

        $this->postJson('/api/departements', ['nom_departement' => 'Test'])->assertForbidden();
    }

    // ---------- Écriture (admin) ----------

    public function test_un_admin_ajoute_un_departement(): void
    {
        $this->connecterEnTantQue('admin');

        $this->postJson('/api/departements', [
            'nom_departement'   => 'Génie Civil',
            'sigle_departement' => 'GC',
        ])
            ->assertCreated() // 201
            ->assertJsonPath('data.sigle_departement', 'GC');

        $this->assertDatabaseHas('departement', ['nom_departement' => 'Génie Civil', 'sigle_departement' => 'GC']);
    }

    public function test_ajout_avec_logo(): void
    {
        if (! function_exists('imagecreatetruecolor')) {
            $this->markTestSkipped('Extension PHP GD absente : impossible de fabriquer une fausse image.');
        }
        Storage::fake('public'); // disque factice : aucun vrai fichier n'est écrit
        $this->connecterEnTantQue('admin');

        $this->post('/api/departements', [
            'nom_departement'   => 'Génie Informatique',
            'sigle_departement' => 'GI',
            'logo_departement'  => UploadedFile::fake()->image('logo.png'),
        ], ['Accept' => 'application/json'])->assertCreated();

        Storage::disk('public')->assertExists('logo/GI.png');
    }

    public function test_ajout_sans_nom_renvoie_422(): void
    {
        $this->connecterEnTantQue('admin');

        $this->postJson('/api/departements', ['sigle_departement' => 'GC'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nom_departement']);
    }

    public function test_sigle_en_double_refuse(): void
    {
        Departement::factory()->create(['sigle_departement' => 'GI']);
        $this->connecterEnTantQue('admin');

        $this->postJson('/api/departements', ['nom_departement' => 'Autre', 'sigle_departement' => 'GI'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['sigle_departement']);
    }

    public function test_un_admin_modifie_un_departement(): void
    {
        $departement = Departement::factory()->create();
        $this->connecterEnTantQue('admin');

        $this->putJson("/api/departements/{$departement->id_departement}", [
            'nom_departement'   => 'Nouveau nom',
            'sigle_departement' => $departement->sigle_departement,
        ])->assertOk()->assertJsonPath('data.nom_departement', 'Nouveau nom');

        $this->assertDatabaseHas('departement', ['id_departement' => $departement->id_departement, 'nom_departement' => 'Nouveau nom']);
    }

    public function test_un_admin_supprime_un_departement_vide(): void
    {
        $departement = Departement::factory()->create();
        $this->connecterEnTantQue('admin');

        $this->deleteJson("/api/departements/{$departement->id_departement}")->assertNoContent(); // 204

        $this->assertDatabaseMissing('departement', ['id_departement' => $departement->id_departement]);
    }

    public function test_suppression_refusee_si_des_filieres_sont_rattachees(): void
    {
        $filiere = Filiere::factory()->create(); // crée aussi son département
        $this->connecterEnTantQue('admin');

        $this->deleteJson("/api/departements/{$filiere->id_departement}")->assertStatus(409);

        $this->assertDatabaseHas('departement', ['id_departement' => $filiere->id_departement]);
    }
}
