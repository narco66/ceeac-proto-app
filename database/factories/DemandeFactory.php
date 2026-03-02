<?php

namespace Database\Factories;

use App\Models\Demande;
use App\Models\Fonctionnaire;
use Illuminate\Database\Eloquent\Factories\Factory;

class DemandeFactory extends Factory
{
    protected $model = Demande::class;

    private static array $objetsVisa = [
        'Demande de visa diplomatique pour mission officielle à l\'étranger',
        'Visa diplomatique pour conférence internationale de la CEEAC',
        'Visa de courtoisie pour délégation étrangère',
        'Demande de visa pour accompagnement d\'une délégation officielle',
        'Visa diplomatique pour représentation à l\'ONU',
    ];

    private static array $objetsCarte = [
        'Renouvellement de carte diplomatique CEEAC',
        'Première délivrance de carte diplomatique',
        'Remplacement de carte diplomatique perdue',
        'Mise à jour de la carte diplomatique suite à changement de poste',
    ];

    private static array $objetsAutorisation = [
        'Autorisation d\'entrée sur le territoire national',
        'Autorisation de sortie du territoire pour mission officielle',
        'Autorisation d\'entrée pour expert en mission de courte durée',
        'Autorisation de sortie pour formation à l\'étranger',
    ];

    private static array $objetsFranchise = [
        'Demande de franchise douanière pour matériel informatique',
        'Franchise douanière pour équipements de bureau de la CEEAC',
        'Importation de véhicule de service en franchise diplomatique',
        'Franchise douanière pour matériel médical',
        'Demande de franchise pour mobilier résidentiel du fonctionnaire',
        'Franchise douanière pour équipements de communication',
    ];

    private static array $objetsImmatriculation = [
        'Immatriculation d\'un véhicule de service à plaque CD',
        'Renouvellement des plaques diplomatiques du véhicule officiel',
        'Immatriculation d\'un véhicule utilitaire diplomatique',
        'Attribution de plaques CD à un nouveau véhicule de mission',
    ];

    public function definition(): array
    {
        $type = fake()->randomElement([
            'visa', 'visa',
            'carte_diplomatique',
            'autorisation',
            'franchise', 'franchise',
            'immatriculation',
        ]);

        [$sousType, $objet, $description] = $this->resolveTypeData($type);

        $statut = fake()->randomElement([
            'brouillon',
            'soumise', 'soumise', 'soumise',
            'en_cours', 'en_cours', 'en_cours',
            'validee', 'validee',
            'rejetee',
            'terminee',
            'annulee',
        ]);

        $dateSoumission = null;
        $dateTraitement = null;
        $dateLimite     = null;

        if ($statut !== 'brouillon' && $statut !== 'annulee') {
            $dateSoumission = fake()->dateTimeBetween('-6 months', '-1 week');
        } elseif ($statut === 'annulee') {
            $dateSoumission = fake()->dateTimeBetween('-3 months', '-1 week');
        }

        if (in_array($statut, ['validee', 'rejetee', 'terminee'])) {
            $dateTraitement = fake()->dateTimeBetween($dateSoumission, 'now');
        }

        if (fake()->boolean(35)) {
            $dateLimite = fake()->dateTimeBetween('now', '+3 months');
        }

        return [
            'fonctionnaire_id'    => Fonctionnaire::factory(),
            'numero_demande'      => Demande::generateNumeroDemande(),
            'type_demande'        => $type,
            'sous_type_demande'   => $sousType,
            'objet'               => $objet,
            'description'         => $description,
            'statut'              => $statut,
            'priorite'            => fake()->randomElement(['basse', 'normale', 'normale', 'haute', 'urgente']),
            'date_soumission'     => $dateSoumission,
            'date_traitement'     => $dateTraitement,
            'date_limite'         => $dateLimite,
            'commentaire_interne' => fake()->optional(0.25)->sentence(),
        ];
    }

    private function resolveTypeData(string $type): array
    {
        return match ($type) {
            'visa' => [
                fake()->randomElement(['visa_diplomatique', 'visa_courtoisie']),
                fake()->randomElement(self::$objetsVisa),
                'Mission officielle pour le compte de la CEEAC. Durée prévue : '
                    . fake()->numberBetween(7, 90) . ' jours. Pays de destination : '
                    . fake()->randomElement(['France', 'Belgique', 'Allemagne', 'États-Unis', 'Chine', 'Maroc', 'Afrique du Sud', 'Éthiopie']),
            ],
            'carte_diplomatique' => [
                null,
                fake()->randomElement(self::$objetsCarte),
                'Conformément à la Convention de Vienne sur les relations diplomatiques et à l\'Accord de siège CEEAC-Gabon.',
            ],
            'autorisation' => [
                fake()->randomElement(['autorisation_entree', 'autorisation_sortie']),
                fake()->randomElement(self::$objetsAutorisation),
                'Demande formulée dans le cadre de la mission diplomatique de la CEEAC. Référence : M-' . fake()->numerify('####') . '.',
            ],
            'franchise' => [
                null,
                fake()->randomElement(self::$objetsFranchise),
                'Importation de biens en franchise douanière conformément à l\'Accord de siège CEEAC et au protocole diplomatique en vigueur.',
            ],
            'immatriculation' => [
                null,
                fake()->randomElement(self::$objetsImmatriculation),
                'Véhicule : ' . fake()->randomElement(['Toyota Land Cruiser', 'Mitsubishi Pajero', 'Mercedes Classe E', 'Peugeot 508', 'Toyota Hilux', 'Nissan Patrol'])
                    . ' ' . fake()->numberBetween(2018, 2025)
                    . ' — Couleur : ' . fake()->randomElement(['Blanc', 'Noir', 'Gris', 'Argent', 'Bleu marine'])
                    . ' — N° chassis : ' . strtoupper(fake()->bothify('??##??##??#####')),
            ],
            default => [null, 'Objet de la demande', null],
        };
    }

    public function brouillon(): static
    {
        return $this->state([
            'statut'          => 'brouillon',
            'date_soumission' => null,
            'date_traitement' => null,
        ]);
    }

    public function soumise(): static
    {
        return $this->state([
            'statut'          => 'soumise',
            'date_soumission' => fake()->dateTimeBetween('-30 days', '-1 day'),
            'date_traitement' => null,
        ]);
    }

    public function enCours(): static
    {
        return $this->state([
            'statut'          => 'en_cours',
            'date_soumission' => fake()->dateTimeBetween('-60 days', '-5 days'),
            'date_traitement' => null,
        ]);
    }

    public function validee(): static
    {
        $submitted = fake()->dateTimeBetween('-90 days', '-15 days');
        return $this->state([
            'statut'          => 'validee',
            'date_soumission' => $submitted,
            'date_traitement' => fake()->dateTimeBetween($submitted, 'now'),
        ]);
    }

    public function rejetee(): static
    {
        $submitted = fake()->dateTimeBetween('-90 days', '-15 days');
        return $this->state([
            'statut'          => 'rejetee',
            'date_soumission' => $submitted,
            'date_traitement' => fake()->dateTimeBetween($submitted, 'now'),
        ]);
    }

    public function terminee(): static
    {
        $submitted = fake()->dateTimeBetween('-120 days', '-20 days');
        return $this->state([
            'statut'          => 'terminee',
            'date_soumission' => $submitted,
            'date_traitement' => fake()->dateTimeBetween($submitted, 'now'),
        ]);
    }

    public function franchise(): static
    {
        return $this->state([
            'type_demande'      => 'franchise',
            'sous_type_demande' => null,
            'objet'             => fake()->randomElement(self::$objetsFranchise),
        ]);
    }
}
