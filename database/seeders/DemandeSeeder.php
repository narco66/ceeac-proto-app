<?php

namespace Database\Seeders;

use App\Models\AyantDroit;
use App\Models\Demande;
use App\Models\Fonctionnaire;
use Illuminate\Database\Seeder;

/**
 * Crée ~150 demandes réparties sur tous les fonctionnaires.
 * Distribution des statuts :
 *   brouillon : 18  (12 %)
 *   soumise   : 27  (18 %)
 *   en_cours  : 45  (30 %)
 *   validee   : 30  (20 %)
 *   rejetee   : 18  (12 %)
 *   terminee  :  9  ( 6 %)
 *   annulee   :  3  ( 2 %)
 *
 * L'Observer DemandeObserver génère automatiquement les entrées
 * historique_demandes et audit_logs lors de chaque création.
 */
class DemandeSeeder extends Seeder
{
    /** Statut => [count, date_soumission_offset, date_traitement] */
    private array $distribution = [
        'brouillon' => 18,
        'soumise'   => 27,
        'en_cours'  => 45,
        'validee'   => 30,
        'rejetee'   => 18,
        'terminee'  => 9,
        'annulee'   => 3,
    ];

    public function run(): void
    {
        $fonctionnaires = Fonctionnaire::all();

        if ($fonctionnaires->isEmpty()) {
            $this->command->warn('DemandeSeeder : aucun fonctionnaire trouvé.');
            return;
        }

        $total = 0;

        foreach ($this->distribution as $statut => $count) {
            for ($i = 0; $i < $count; $i++) {
                $fonctionnaire = $fonctionnaires->random();

                $demande = $this->createDemande($statut, $fonctionnaire->id);

                // Attacher aléatoirement 0-2 ayants droit du même fonctionnaire
                $ayantsDroit = AyantDroit::where('fonctionnaire_id', $fonctionnaire->id)
                    ->inRandomOrder()
                    ->limit(rand(0, 2))
                    ->pluck('id');

                if ($ayantsDroit->isNotEmpty()) {
                    $demande->ayantsDroit()->sync($ayantsDroit);
                }

                $total++;
            }
        }

        $this->command->info("DemandeSeeder : {$total} demandes créées (historique + audit auto via observer).");
    }

    private function createDemande(string $statut, int $fonctionnaireId): Demande
    {
        $baseAttrs = ['fonctionnaire_id' => $fonctionnaireId];

        return match ($statut) {
            'brouillon' => Demande::factory()->brouillon()->create($baseAttrs),
            'soumise'   => Demande::factory()->soumise()->create($baseAttrs),
            'en_cours'  => Demande::factory()->enCours()->create($baseAttrs),
            'validee'   => Demande::factory()->validee()->create($baseAttrs),
            'rejetee'   => Demande::factory()->rejetee()->create($baseAttrs),
            'terminee'  => Demande::factory()->terminee()->create($baseAttrs),
            'annulee'   => Demande::factory()->soumise()->create(
                array_merge($baseAttrs, ['statut' => 'annulee'])
            ),
            default     => Demande::factory()->create($baseAttrs),
        };
    }
}
