<?php

namespace Database\Seeders;

use App\Models\NotificationApp;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

/**
 * Crée ~6-8 notifications par utilisateur.
 * Mix de types, priorités et états lu/non-lu.
 * Volume cible : ~300 notifications.
 */
class NotificationSeeder extends Seeder
{
    private array $notifsByRole = [
        // Contenu adapté au rôle de chaque type d'utilisateur

        'admin' => [
            ['type' => 'systeme', 'titre' => 'Sauvegarde système effectuée', 'message' => 'La sauvegarde automatique de la base de données a été réalisée avec succès.'],
            ['type' => 'systeme', 'titre' => 'Mise à jour du portail CEEAC', 'message' => 'Le portail a été mis à jour vers la version 2.1. Aucune action requise.'],
            ['type' => 'rappel', 'titre' => 'Rapport mensuel disponible', 'message' => '15 nouvelles demandes ont été traitées ce mois-ci.'],
        ],

        'validation' => [
            ['type' => 'demande_soumise', 'titre' => 'Nouvelle demande à instruire', 'message' => 'Une nouvelle demande a été soumise et attend votre traitement.'],
            ['type' => 'demande_soumise', 'titre' => 'Demande urgente reçue', 'message' => 'Une demande prioritaire vient d\'être soumise — traitement rapide requis.'],
            ['type' => 'rappel', 'titre' => 'Rappel : 3 demandes en attente', 'message' => 'Vous avez 3 demandes en attente de validation depuis plus de 48 heures.'],
            ['type' => 'rappel', 'titre' => 'File de validation chargée', 'message' => 'Plusieurs dossiers sont en attente dans votre file de validation.'],
        ],

        'fonctionnaire' => [
            ['type' => 'demande_validee', 'titre' => 'Demande approuvée', 'message' => 'Votre demande a été approuvée par toutes les instances compétentes.'],
            ['type' => 'demande_rejetee', 'titre' => 'Demande rejetée', 'message' => 'Votre demande n\'a pas été approuvée. Consultez les motifs dans votre espace demandes.'],
            ['type' => 'document_genere', 'titre' => 'Document officiel disponible', 'message' => 'Le document relatif à votre demande est disponible au téléchargement.'],
            ['type' => 'rappel', 'titre' => 'Demande en attente de soumission', 'message' => 'Vous avez un brouillon non soumis depuis plus de 7 jours.'],
            ['type' => 'systeme', 'titre' => 'Profil mis à jour', 'message' => 'Vos informations de profil ont été mises à jour avec succès.'],
        ],
    ];

    public function run(): void
    {
        $users = User::with('roles')->get();
        $total = 0;

        foreach ($users as $user) {
            $roleName = $user->roles->first()?->name ?? 'fonctionnaire';

            $pool = match (true) {
                $roleName === 'admin'                                                    => $this->notifsByRole['admin'],
                in_array($roleName, ['secretaire_general', 'directeur_protocole', 'chef_service', 'agent_protocole'])
                                                                                         => $this->notifsByRole['validation'],
                default                                                                  => $this->notifsByRole['fonctionnaire'],
            };

            $count = rand(5, 9);

            for ($i = 0; $i < $count; $i++) {
                $notifTemplate = $pool[array_rand($pool)];
                $lu            = fake()->boolean(60);
                $dateEnvoi     = Carbon::now()->subDays(rand(0, 90))->subHours(rand(0, 23));

                NotificationApp::create([
                    'utilisateur_id' => $user->id,
                    'titre'          => $notifTemplate['titre'],
                    'message'        => $notifTemplate['message'],
                    'type'           => $notifTemplate['type'],
                    'data'           => null,
                    'date_envoi'     => $dateEnvoi,
                    'date_lecture'   => $lu ? $dateEnvoi->copy()->addHours(rand(1, 72)) : null,
                    'lu'             => $lu,
                    'priorite'       => fake()->randomElement(['basse', 'normale', 'normale', 'normale', 'haute']),
                ]);

                $total++;
            }
        }

        $this->command->info("NotificationSeeder : {$total} notifications créées pour " . $users->count() . ' utilisateurs.');
    }
}
