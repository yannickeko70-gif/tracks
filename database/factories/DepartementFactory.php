<?php

namespace Database\Factories;

use App\Models\Departement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Departement>
 */
class DepartementFactory extends Factory
{
    public function definition(): array
    {
        $domaine = fake()->unique()->word(); // unique() : jamais deux fois la même valeur

        return [
            'nom_departement'         => 'Génie ' . ucfirst($domaine),
            'sigle_departement'       => strtoupper(fake()->unique()->lexify('G???')), // ex. GKTB
            'description_departement' => fake()->sentence(10),
            'logo_departement'        => null,
        ];
    }
}
