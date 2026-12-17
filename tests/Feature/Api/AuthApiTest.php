<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase; // base vide et migrée avant chaque test

    public function test_connexion_reussie_renvoie_un_jeton_et_les_roles(): void
    {
        User::factory()->avecRole('admin')->create([
            'email'    => 'admin@test.cm',
            'password' => 'secret123',
        ]);

        $reponse = $this->postJson('/api/auth/login', [
            'email'    => 'admin@test.cm',
            'password' => 'secret123',
        ]);

        $reponse->assertOk()
            ->assertJsonStructure(['token', 'type', 'user' => ['id_user', 'email'], 'roles'])
            ->assertJsonPath('roles', ['admin'])
            ->assertJsonMissingPath('user.password'); // le mot de passe ne sort jamais

        $this->assertDatabaseCount('personal_access_tokens', 1);
    }

    public function test_connexion_refusee_avec_un_mauvais_mot_de_passe(): void
    {
        User::factory()->create(['email' => 'admin@test.cm', 'password' => 'secret123']);

        $this->postJson('/api/auth/login', ['email' => 'admin@test.cm', 'password' => 'faux'])
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Email ou mot de passe incorrect.');
    }

    public function test_connexion_exige_email_et_mot_de_passe(): void
    {
        $this->postJson('/api/auth/login', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email', 'password']);
    }

    public function test_me_renvoie_l_utilisateur_connecte_et_ses_roles(): void
    {
        $user = $this->connecterEnTantQue('responsable');

        $this->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('user.email', $user->email)
            ->assertJsonPath('roles', ['responsable']);
    }

    public function test_me_sans_jeton_renvoie_401(): void
    {
        $this->getJson('/api/auth/me')->assertUnauthorized();
    }

    public function test_deconnexion_supprime_le_jeton(): void
    {
        $user = User::factory()->create();
        $jeton = $user->createToken('test')->plainTextToken;

        $this->withToken($jeton)->postJson('/api/auth/logout')->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
}
