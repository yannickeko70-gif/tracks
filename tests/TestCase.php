<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Laravel\Sanctum\Sanctum;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Les vues Blade appellent @vite : sans "npm run build", elles plantent pendant les tests
        $this->withoutVite();
    }

    /**
     * Crée un utilisateur avec le rôle demandé et le connecte (jeton Sanctum simulé).
     * Exemple : $this->connecterEnTantQue('admin');
     */
    protected function connecterEnTantQue(string $role): User
    {
        $user = User::factory()->avecRole($role)->create();

        Sanctum::actingAs($user); // équivaut à envoyer "Authorization: Bearer <jeton>"

        return $user;
    }
}
