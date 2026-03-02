<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer les permissions
        $permissions = [
            // Demandes
            'demandes.index',
            'demandes.create',
            'demandes.show',
            'demandes.edit',
            'demandes.delete',
            'demandes.submit',
            'demandes.cancel',

            // Validations
            'validations.index',
            'validations.process',
            'validations.history',

            // Fonctionnaires
            'fonctionnaires.index',
            'fonctionnaires.create',
            'fonctionnaires.show',
            'fonctionnaires.edit',
            'fonctionnaires.delete',
            'fonctionnaires.toggle-status',

            // Ayants droit
            'ayants-droit.index',
            'ayants-droit.create',
            'ayants-droit.show',
            'ayants-droit.edit',
            'ayants-droit.delete',
            'ayants-droit.toggle-status',

            // Documents
            'documents.view',
            'documents.download',
            'documents.generate',

            // Notifications
            'notifications.index',
            'notifications.read',
            'notifications.delete',

            // Exports
            'exports.fonctionnaires',
            'exports.ayants-droit',
            'exports.demandes',
            'exports.validations',

            // Administration
            'admin.dashboard',
            'admin.users',
            'admin.roles',
            'admin.permissions',
            'admin.settings',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Créer les rôles (snake_case conforme CdC — supprimer Secretaire_Général accentué)
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $SGRole = Role::firstOrCreate(['name' => 'secretaire_general']);
        $directeurRole = Role::firstOrCreate(['name' => 'directeur_protocole']);
        $chefServiceRole = Role::firstOrCreate(['name' => 'chef_service']);
        $agentProtocoleRole = Role::firstOrCreate(['name' => 'agent_protocole']);
        $fonctionnaireRole = Role::firstOrCreate(['name' => 'fonctionnaire']);

        // Attribuer les permissions aux rôles

        // Admin (DSI) : toutes les permissions
        $adminRole->givePermissionTo(Permission::all());

        // Secrétaire Général : validation niveau 3 + supervision — sans droits admin SI
        $SGRole->givePermissionTo([
            'admin.dashboard',
            'demandes.index',
            'demandes.show',
            'validations.index',
            'validations.process',
            'validations.history',
            'fonctionnaires.index',
            'fonctionnaires.show',
            'ayants-droit.index',
            'ayants-droit.show',
            'documents.view',
            'documents.download',
            'documents.generate',
            'notifications.index',
            'notifications.read',
            'notifications.delete',
            'exports.demandes',
            'exports.validations',
        ]);

        // Directeur Protocole : validation niveau 2
        $directeurRole->givePermissionTo([
            'demandes.index',
            'demandes.show',
            'validations.index',
            'validations.process',
            'validations.history',
            'fonctionnaires.index',
            'fonctionnaires.create',
            'fonctionnaires.show',
            'fonctionnaires.edit',
            'ayants-droit.index',
            'ayants-droit.show',
            'documents.view',
            'documents.download',
            'documents.generate',
            'notifications.index',
            'notifications.read',
            'notifications.delete',
            'exports.demandes',
            'exports.validations',
            'exports.fonctionnaires',
        ]);

        // Chef de service : la plupart des permissions sauf admin
        $chefServiceRole->givePermissionTo([
            'demandes.index',
            'demandes.show',
            'demandes.edit',
            'demandes.delete',
            'validations.index',
            'validations.process',
            'validations.history',
            'fonctionnaires.index',
            'fonctionnaires.create',
            'fonctionnaires.show',
            'fonctionnaires.edit',
            'fonctionnaires.delete',
            'fonctionnaires.toggle-status',
            'ayants-droit.index',
            'ayants-droit.create',
            'ayants-droit.show',
            'ayants-droit.edit',
            'ayants-droit.delete',
            'ayants-droit.toggle-status',
            'documents.view',
            'documents.download',
            'documents.generate',
            'notifications.index',
            'notifications.read',
            'notifications.delete',
            'exports.fonctionnaires',
            'exports.ayants-droit',
            'exports.demandes',
            'exports.validations',
        ]);

        // Agent protocole : permissions de validation et consultation
        $agentProtocoleRole->givePermissionTo([
            'demandes.index',
            'demandes.show',
            'validations.index',
            'validations.process',
            'validations.history',
            'fonctionnaires.index',
            'fonctionnaires.show',
            'ayants-droit.index',
            'ayants-droit.show',
            'documents.view',
            'documents.download',
            'documents.generate',
            'notifications.index',
            'notifications.read',
            'notifications.delete',
        ]);

        // Fonctionnaire : permissions de base
        $fonctionnaireRole->givePermissionTo([
            'demandes.index',
            'demandes.create',
            'demandes.show',
            'demandes.edit',
            'demandes.delete',
            'demandes.submit',
            'demandes.cancel',
            'ayants-droit.index',
            'ayants-droit.create',
            'ayants-droit.show',
            'ayants-droit.edit',
            'ayants-droit.delete',
            'ayants-droit.toggle-status',
            'documents.view',
            'documents.download',
            'notifications.index',
            'notifications.read',
            'notifications.delete',
        ]);
    }
}
