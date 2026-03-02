<?php

namespace Database\Seeders;

use App\Models\Demande;
use App\Models\Fonctionnaire;
use App\Models\User;
use App\Models\Validation;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

/**
 * Crée les étapes de validation pour les demandes traitées.
 *
 * Workflow 3 étapes :
 *   étape 1 → chef_service      (chef1.protocole, chef2.protocole)
 *   étape 2 → directeur_protocole
 *   étape 3 → secretaire_general
 *
 * Règles :
 *   soumise    → aucune validation
 *   en_cours   → étape 1 (en_attente ou approuvee) ; si approuvée → étape 2 optionnelle
 *   validee    → étapes 1, 2, 3 toutes approuvées
 *   rejetee    → étapes 1 ou 2 ou 3, la dernière est rejetée
 *   terminee   → étapes 1, 2, 3 toutes approuvées
 */
class ValidationSeeder extends Seeder
{
    public function run(): void
    {
        // ---- Chargement des valideurs ----
        $sgFonctionnaire       = User::where('email', 'sg@ceeac.int')->first()?->fonctionnaire;
        $directeurFonctionnaire = User::where('email', 'directeur.protocole@ceeac.int')->first()?->fonctionnaire;
        $chefsFonctionnaires   = User::whereIn('email', ['chef1.protocole@ceeac.int', 'chef2.protocole@ceeac.int'])
            ->get()
            ->map(fn(User $u) => $u->fonctionnaire)
            ->filter();

        if (!$sgFonctionnaire || !$directeurFonctionnaire || $chefsFonctionnaires->isEmpty()) {
            $this->command->warn('ValidationSeeder : valideurs manquants — exécutez AdminSeeder en premier.');
            return;
        }

        $total = 0;

        // ---- Demandes en_cours : étape 1 ± 2 ----
        Demande::where('statut', 'en_cours')->get()->each(
            function (Demande $demande) use ($chefsFonctionnaires, $directeurFonctionnaire, &$total) {
                $chef         = $chefsFonctionnaires->random();
                $baseDate     = Carbon::parse($demande->date_soumission ?? now()->subDays(30));
                $etape1Statut = fake()->randomElement(['en_attente', 'en_attente', 'approuvee']);

                Validation::create([
                    'demande_id'      => $demande->id,
                    'valideur_id'     => $chef->id,
                    'etape'           => 1,
                    'statut'          => $etape1Statut,
                    'date_validation' => $etape1Statut === 'approuvee' ? $baseDate->copy()->addDays(rand(1, 5)) : null,
                    'decision'        => $etape1Statut === 'approuvee' ? 'approuver' : null,
                    'commentaire'     => $etape1Statut === 'approuvee' ? fake()->optional(0.4)->sentence() : null,
                ]);
                $total++;

                // 40 % : étape 2 en_attente si étape 1 approuvée
                if ($etape1Statut === 'approuvee' && fake()->boolean(40)) {
                    Validation::create([
                        'demande_id'  => $demande->id,
                        'valideur_id' => $directeurFonctionnaire->id,
                        'etape'       => 2,
                        'statut'      => 'en_attente',
                    ]);
                    $total++;
                }
            }
        );

        // ---- Demandes validees + terminées : 3 étapes approuvées ----
        Demande::whereIn('statut', ['validee', 'terminee'])->get()->each(
            function (Demande $demande) use ($chefsFonctionnaires, $directeurFonctionnaire, $sgFonctionnaire, &$total) {
                $chef     = $chefsFonctionnaires->random();
                $baseDate = Carbon::parse($demande->date_soumission ?? now()->subDays(60));

                Validation::create([
                    'demande_id'      => $demande->id,
                    'valideur_id'     => $chef->id,
                    'etape'           => 1,
                    'statut'          => 'approuvee',
                    'decision'        => 'approuver',
                    'date_validation' => $baseDate->copy()->addDays(rand(1, 5)),
                    'commentaire'     => fake()->optional(0.35)->sentence(),
                ]);

                Validation::create([
                    'demande_id'      => $demande->id,
                    'valideur_id'     => $directeurFonctionnaire->id,
                    'etape'           => 2,
                    'statut'          => 'approuvee',
                    'decision'        => 'approuver',
                    'date_validation' => $baseDate->copy()->addDays(rand(6, 12)),
                    'commentaire'     => fake()->optional(0.25)->sentence(),
                ]);

                Validation::create([
                    'demande_id'      => $demande->id,
                    'valideur_id'     => $sgFonctionnaire->id,
                    'etape'           => 3,
                    'statut'          => 'approuvee',
                    'decision'        => 'approuver',
                    'date_validation' => $baseDate->copy()->addDays(rand(13, 20)),
                    'commentaire'     => fake()->optional(0.5)->randomElement([
                        'Approuvé par le Secrétaire Général.',
                        'Dossier complet — décision favorable.',
                        'Demande traitée conformément aux dispositions en vigueur.',
                    ]),
                ]);

                $total += 3;
            }
        );

        // ---- Demandes rejetees : chaîne jusqu'à l'étape de rejet ----
        Demande::where('statut', 'rejetee')->get()->each(
            function (Demande $demande) use ($chefsFonctionnaires, $directeurFonctionnaire, $sgFonctionnaire, &$total) {
                $chef         = $chefsFonctionnaires->random();
                $rejetEtape   = fake()->randomElement([1, 1, 2, 3]);
                $baseDate     = Carbon::parse($demande->date_soumission ?? now()->subDays(45));
                $motifs       = [
                    'Dossier incomplet — pièces justificatives manquantes.',
                    'Demande non conforme aux dispositions de l\'accord de siège.',
                    'Motif de la demande insuffisamment justifié.',
                    'Informations incorrectes ou contradictoires dans le dossier.',
                    'Délai réglementaire non respecté.',
                ];

                // Étape 1
                Validation::create([
                    'demande_id'      => $demande->id,
                    'valideur_id'     => $chef->id,
                    'etape'           => 1,
                    'statut'          => $rejetEtape === 1 ? 'rejetee' : 'approuvee',
                    'decision'        => $rejetEtape === 1 ? 'rejeter' : 'approuver',
                    'date_validation' => $baseDate->copy()->addDays(rand(1, 5)),
                    'motif_rejet'     => $rejetEtape === 1 ? fake()->randomElement($motifs) : null,
                ]);
                $total++;

                if ($rejetEtape >= 2) {
                    Validation::create([
                        'demande_id'      => $demande->id,
                        'valideur_id'     => $directeurFonctionnaire->id,
                        'etape'           => 2,
                        'statut'          => $rejetEtape === 2 ? 'rejetee' : 'approuvee',
                        'decision'        => $rejetEtape === 2 ? 'rejeter' : 'approuver',
                        'date_validation' => $baseDate->copy()->addDays(rand(6, 12)),
                        'motif_rejet'     => $rejetEtape === 2 ? fake()->randomElement($motifs) : null,
                    ]);
                    $total++;
                }

                if ($rejetEtape === 3) {
                    Validation::create([
                        'demande_id'      => $demande->id,
                        'valideur_id'     => $sgFonctionnaire->id,
                        'etape'           => 3,
                        'statut'          => 'rejetee',
                        'decision'        => 'rejeter',
                        'date_validation' => $baseDate->copy()->addDays(rand(13, 20)),
                        'motif_rejet'     => fake()->randomElement($motifs),
                    ]);
                    $total++;
                }
            }
        );

        $this->command->info("ValidationSeeder : {$total} validations créées.");
    }
}
