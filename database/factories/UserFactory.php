<?php

namespace Database\Factories;

use App\Models\Departement;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * Adaptée à la table users du projet (name_user, matricule, id_departement…).
 *
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    // Mot de passe haché une seule fois pour tous les utilisateurs créés (plus rapide)
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name_user'      => fake()->firstName(),
            'last_name_user' => fake()->lastName(),
            'email'          => fake()->unique()->safeEmail(),
            'matricule'      => strtoupper(fake()->unique()->bothify('MAT#####')),
            'phone_number'   => '+2376' . fake()->numerify('########'),
            'date_of_birth'  => fake()->dateTimeBetween('-40 years', '-18 years')->format('Y-m-d'),
            'sexe'           => fake()->randomElement(['M', 'F']),
            'password'       => static::$password ??= Hash::make('password'),
            'id_departement' => Departement::factory(),
        ];
    }

    /**
     * État : donne un rôle à l'utilisateur après sa création.
     * Exemple : User::factory()->avecRole('admin')->create();
     */
    public function avecRole(string $libelle): static
    {
        return $this->afterCreating(function (User $user) use ($libelle) {
            $role = Role::firstOrCreate(['libelle_role' => $libelle]);
            $user->roles()->attach($role->id_role);
        });
    }
}
