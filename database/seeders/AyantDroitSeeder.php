<?php

namespace Database\Seeders;

use App\Models\AyantDroit;
use App\Models\Fonctionnaire;
use Illuminate\Database\Seeder;

/**
 * Crée 1 à 4 ayants droit par fonctionnaire.
 * Volume cible : ~120 ayants droit (pour ~40 fonctionnaires usagers).
 * Les fonctionnaires du personnel protocole (AdminSeeder) peuvent aussi
 * avoir des ayants droit.
 */
class AyantDroitSeeder extends Seeder
{
    public function run(): void
    {
        $total = 0;

        Fonctionnaire::all()->each(function (Fonctionnaire $fonctionnaire) use (&$total) {
            $count = rand(1, 4);

            // Garantir au moins un conjoint pour les fonctionnaires ayant 2+ ayants droit
            if ($count >= 2) {
                AyantDroit::factory()->conjoint()->create([
                    'fonctionnaire_id' => $fonctionnaire->id,
                ]);
                AyantDroit::factory($count - 1)->enfant()->create([
                    'fonctionnaire_id' => $fonctionnaire->id,
                ]);
            } else {
                AyantDroit::factory()->create([
                    'fonctionnaire_id' => $fonctionnaire->id,
                ]);
            }

            $total += $count;
        });

        $this->command->info("AyantDroitSeeder : {$total} ayants droit créés.");
    }
}
