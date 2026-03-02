<?php

namespace Database\Factories;

use App\Models\Demande;
use App\Models\Fonctionnaire;
use App\Models\Validation;
use Illuminate\Database\Eloquent\Factories\Factory;

class ValidationFactory extends Factory
{
    protected $model = Validation::class;

    public function definition(): array
    {
        $statut = fake()->randomElement(['en_attente', 'en_attente', 'approuvee', 'rejetee']);

        $decision       = null;
        $dateValidation = null;
        $commentaire    = null;
        $motifRejet     = null;

        if ($statut === 'approuvee') {
            $decision       = 'approuver';
            $dateValidation = fake()->dateTimeBetween('-30 days', 'now');
            $commentaire    = fake()->optional(0.5)->sentence();
        } elseif ($statut === 'rejetee') {
            $decision       = 'rejeter';
            $dateValidation = fake()->dateTimeBetween('-30 days', 'now');
            $motifRejet     = fake()->randomElement([
                'Dossier incomplet — pièces justificatives manquantes.',
                'Demande non conforme aux dispositions de l\'accord de siège.',
                'Délai de traitement dépassé sans réponse du demandeur.',
                'Informations incorrectes dans le formulaire.',
                'Motif de la demande insuffisamment justifié.',
            ]);
        }

        return [
            'demande_id'      => Demande::factory(),
            'valideur_id'     => Fonctionnaire::factory(),
            'etape'           => fake()->numberBetween(1, 3),
            'statut'          => $statut,
            'date_validation' => $dateValidation,
            'commentaire'     => $commentaire,
            'decision'        => $decision,
            'motif_rejet'     => $motifRejet,
        ];
    }

    public function enAttente(): static
    {
        return $this->state(['statut' => 'en_attente', 'decision' => null, 'date_validation' => null]);
    }

    public function approuvee(): static
    {
        return $this->state([
            'statut'          => 'approuvee',
            'decision'        => 'approuver',
            'date_validation' => fake()->dateTimeBetween('-15 days', 'now'),
        ]);
    }

    public function rejetee(): static
    {
        return $this->state([
            'statut'          => 'rejetee',
            'decision'        => 'rejeter',
            'date_validation' => fake()->dateTimeBetween('-15 days', 'now'),
            'motif_rejet'     => 'Dossier incomplet — pièces justificatives manquantes.',
        ]);
    }
}
