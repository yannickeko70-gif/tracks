<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * php artisan db:seed  (ou php artisan migrate:fresh --seed)
     * L'ordre compte : les rôles et les départements doivent exister avant les utilisateurs.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            AcademiqueSeeder::class,
            UtilisateurSeeder::class,
        ]);
    }
}
