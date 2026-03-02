<?php

namespace Database\Seeders;

use App\Models\Fonctionnaire;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Crée les comptes utilisateurs fixes du personnel CEEAC-Protocole.
 * Mot de passe commun (dev) : P@ssw0rd!
 * Les Fonctionnaires créés ici servent de valideurs dans les étapes 1-3.
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // ---------------------------------------------------------------
        // 1. Administrateur système (DSI) — pas de profil Fonctionnaire
        // ---------------------------------------------------------------
        $admin = User::firstOrCreate(
            ['email' => 'admin@ceeac.int'],
            [
                'name'              => 'Administrateur Système',
                'password'          => 'P@ssw0rd!',
                'email_verified_at' => now(),
            ]
        );
        $admin->syncRoles(['admin']);

        // ---------------------------------------------------------------
        // 2. Secrétaire Général (valideur étape 3)
        // ---------------------------------------------------------------
        $sg = User::firstOrCreate(
            ['email' => 'sg@ceeac.int'],
            [
                'name'              => 'Pr. OWONO MBA Christophe',
                'password'          => 'P@ssw0rd!',
                'email_verified_at' => now(),
            ]
        );
        $sg->syncRoles(['secretaire_general']);

        Fonctionnaire::firstOrCreate(
            ['user_id' => $sg->id],
            [
                'nom'                => 'OWONO MBA',
                'prenom'             => 'Christophe',
                'email'              => 'sg@ceeac.int',
                'telephone'          => '+241 01 44 00 01',
                'poste'              => 'Secrétaire Général',
                'direction'          => 'Secrétariat Général',
                'grade'              => 'A1',
                'categorie'          => '1',
                'date_prise_service' => '2019-01-15',
                'nationalite'        => 'Gabonais',
                'pays_affectation'   => 'Gabon',
                'passeport_num'      => 'GA1100001',
                'passeport_expire_at' => '2028-01-14',
                'adresse'            => 'Siège CEEAC, Boulevard Triomphal, Libreville',
                'statut'             => 'actif',
            ]
        );

        // ---------------------------------------------------------------
        // 3. Directeur du Protocole (valideur étape 2)
        // ---------------------------------------------------------------
        $directeur = User::firstOrCreate(
            ['email' => 'directeur.protocole@ceeac.int'],
            [
                'name'              => 'Mme NKOGHE Angélique',
                'password'          => 'P@ssw0rd!',
                'email_verified_at' => now(),
            ]
        );
        $directeur->syncRoles(['directeur_protocole']);

        Fonctionnaire::firstOrCreate(
            ['user_id' => $directeur->id],
            [
                'nom'                => 'NKOGHE',
                'prenom'             => 'Angélique',
                'email'              => 'directeur.protocole@ceeac.int',
                'telephone'          => '+241 01 44 00 02',
                'poste'              => 'Directeur du Protocole et des Relations Extérieures',
                'direction'          => 'Direction du Protocole et des Relations Extérieures',
                'grade'              => 'A1',
                'categorie'          => '2',
                'date_prise_service' => '2016-03-01',
                'nationalite'        => 'Gabonaise',
                'pays_affectation'   => 'Gabon',
                'passeport_num'      => 'GA1100002',
                'passeport_expire_at' => '2027-03-01',
                'adresse'            => 'Siège CEEAC, Boulevard Triomphal, Libreville',
                'statut'             => 'actif',
            ]
        );

        // ---------------------------------------------------------------
        // 4. Chef de service 1 (valideur étape 1 — principal)
        // ---------------------------------------------------------------
        $chef1 = User::firstOrCreate(
            ['email' => 'chef1.protocole@ceeac.int'],
            [
                'name'              => 'M. OYONO Jean-Pierre',
                'password'          => 'P@ssw0rd!',
                'email_verified_at' => now(),
            ]
        );
        $chef1->syncRoles(['chef_service']);

        Fonctionnaire::firstOrCreate(
            ['user_id' => $chef1->id],
            [
                'nom'                => 'OYONO',
                'prenom'             => 'Jean-Pierre',
                'email'              => 'chef1.protocole@ceeac.int',
                'telephone'          => '+241 01 44 00 03',
                'poste'              => 'Chef de Service Protocole',
                'direction'          => 'Direction du Protocole et des Relations Extérieures',
                'grade'              => 'A2',
                'categorie'          => '3',
                'date_prise_service' => '2013-06-10',
                'nationalite'        => 'Gabonais',
                'pays_affectation'   => 'Gabon',
                'passeport_num'      => 'GA1100003',
                'passeport_expire_at' => '2026-06-09',
                'adresse'            => 'Siège CEEAC, Boulevard Triomphal, Libreville',
                'statut'             => 'actif',
            ]
        );

        // ---------------------------------------------------------------
        // 5. Chef de service 2 (valideur étape 1 — suppléant)
        // ---------------------------------------------------------------
        $chef2 = User::firstOrCreate(
            ['email' => 'chef2.protocole@ceeac.int'],
            [
                'name'              => 'M. MBA Christian',
                'password'          => 'P@ssw0rd!',
                'email_verified_at' => now(),
            ]
        );
        $chef2->syncRoles(['chef_service']);

        Fonctionnaire::firstOrCreate(
            ['user_id' => $chef2->id],
            [
                'nom'                => 'MBA',
                'prenom'             => 'Christian',
                'email'              => 'chef2.protocole@ceeac.int',
                'telephone'          => '+241 01 44 00 04',
                'poste'              => 'Chef de Service Visas et Autorisations',
                'direction'          => 'Direction du Protocole et des Relations Extérieures',
                'grade'              => 'A2',
                'categorie'          => '3',
                'date_prise_service' => '2015-09-01',
                'nationalite'        => 'Camerounais',
                'pays_affectation'   => 'Gabon',
                'passeport_num'      => 'CM1100004',
                'passeport_expire_at' => '2027-08-31',
                'adresse'            => 'Siège CEEAC, Boulevard Triomphal, Libreville',
                'statut'             => 'actif',
            ]
        );

        // ---------------------------------------------------------------
        // 6. Agent de protocole 1
        // ---------------------------------------------------------------
        $agent1 = User::firstOrCreate(
            ['email' => 'agent1.protocole@ceeac.int'],
            [
                'name'              => 'M. ONDO Rodrigue',
                'password'          => 'P@ssw0rd!',
                'email_verified_at' => now(),
            ]
        );
        $agent1->syncRoles(['agent_protocole']);

        Fonctionnaire::firstOrCreate(
            ['user_id' => $agent1->id],
            [
                'nom'                => 'ONDO',
                'prenom'             => 'Rodrigue',
                'email'              => 'agent1.protocole@ceeac.int',
                'telephone'          => '+241 01 44 00 05',
                'poste'              => 'Agent de Protocole',
                'direction'          => 'Direction du Protocole et des Relations Extérieures',
                'grade'              => 'B1',
                'categorie'          => '4',
                'date_prise_service' => '2020-02-17',
                'nationalite'        => 'Gabonais',
                'pays_affectation'   => 'Gabon',
                'passeport_num'      => 'GA1100005',
                'passeport_expire_at' => '2029-02-16',
                'adresse'            => 'Siège CEEAC, Boulevard Triomphal, Libreville',
                'statut'             => 'actif',
            ]
        );

        // ---------------------------------------------------------------
        // 7. Agent de protocole 2
        // ---------------------------------------------------------------
        $agent2 = User::firstOrCreate(
            ['email' => 'agent2.protocole@ceeac.int'],
            [
                'name'              => 'Mme MOUSSAVOU Christine',
                'password'          => 'P@ssw0rd!',
                'email_verified_at' => now(),
            ]
        );
        $agent2->syncRoles(['agent_protocole']);

        Fonctionnaire::firstOrCreate(
            ['user_id' => $agent2->id],
            [
                'nom'                => 'MOUSSAVOU',
                'prenom'             => 'Christine',
                'email'              => 'agent2.protocole@ceeac.int',
                'telephone'          => '+241 01 44 00 06',
                'poste'              => 'Agente de Protocole',
                'direction'          => 'Direction du Protocole et des Relations Extérieures',
                'grade'              => 'B1',
                'categorie'          => '4',
                'date_prise_service' => '2021-07-05',
                'nationalite'        => 'Congolaise',
                'pays_affectation'   => 'Gabon',
                'passeport_num'      => 'CG1100006',
                'passeport_expire_at' => '2028-07-04',
                'adresse'            => 'Siège CEEAC, Boulevard Triomphal, Libreville',
                'statut'             => 'actif',
            ]
        );

        $this->command->info('AdminSeeder : 7 utilisateurs fixes créés (admin + 6 personnels protocole).');
    }
}
