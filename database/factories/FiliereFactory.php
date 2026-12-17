<?php

namespace Database\Factories;

use App\Models\Departement;
use App\Models\Filiere;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Filiere>
 */
class FiliereFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code_filiere'        => strtoupper(fake()->unique()->bothify('??##')), // ex. GL42 (clé primaire, 10 car. max)
            // Une factory peut en appeler une autre : un département est créé automatiquement
            'id_departement'      => Departement::factory(),
            'nom_filiere'         => ucfirst(fake()->words(3, true)),
            'description_filiere' => fake()->sentence(8),
            'duree_filiere'       => fake()->randomElement([2, 3, 5]),
        ];
    }
}
