<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Ordre d'exécution des seeders — respecte les contraintes de clé étrangère :
 *
 *  1. RolePermissionSeeder  → rôles + permissions (Spatie)
 *  2. AdminSeeder           → 7 utilisateurs fixes + fonctionnaires personnel
 *  3. FonctionnaireSeeder   → 40 fonctionnaires demandeurs
 *  4. AyantDroitSeeder      → ~120 ayants droit
 *  5. DemandeSeeder         → ~150 demandes (observer → historique + audit auto)
 *  6. ValidationSeeder      → validations étapes 1-3
 *  7. DocumentSeeder        → pièces jointes + documents générés
 *  8. NotificationSeeder    → ~300 notifications
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            AdminSeeder::class,
            FonctionnaireSeeder::class,
            AyantDroitSeeder::class,
            DemandeSeeder::class,
            ValidationSeeder::class,
            DocumentSeeder::class,
            NotificationSeeder::class,
        ]);
    }
}
