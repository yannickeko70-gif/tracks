<?php

namespace Database\Factories;

use App\Models\Niveau;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Niveau>
 */
class NiveauFactory extends Factory
{
    public function definition(): array
    {
        return [
            // le libellé est unique en base : on ajoute un numéro aléatoire unique
            'libelle_niveau' => 'Niveau ' . fake()->unique()->numberBetween(1, 99999),
        ];
    }
}
