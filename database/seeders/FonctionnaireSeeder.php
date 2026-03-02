<?php

namespace Database\Seeders;

use App\Models\Fonctionnaire;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

/**
 * Crée 40 fonctionnaires demandeurs avec leurs comptes utilisateur.
 * Ces fonctionnaires soumettront des demandes dans DemandeSeeder.
 */
class FonctionnaireSeeder extends Seeder
{
    public function run(): void
    {
        $role = Role::where('name', 'fonctionnaire')->first();

        Fonctionnaire::factory(40)
            ->create()
            ->each(function (Fonctionnaire $fonctionnaire) use ($role) {
                $fonctionnaire->user->syncRoles([$role]);
            });

        $this->command->info('FonctionnaireSeeder : 40 fonctionnaires créés avec rôle fonctionnaire.');
    }
}
