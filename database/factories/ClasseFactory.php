<?php

namespace Database\Factories;

use App\Models\Classe;
use App\Models\Niveau;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Classe>
 */
class ClasseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code_classe'   => strtoupper(fake()->unique()->bothify('??-##?')), // ex. GL-12A
            'id_niveau'     => Niveau::factory(),
            'nbre_etudiant' => fake()->numberBetween(15, 60),
        ];
    }
}
