<?php

namespace Database\Factories;

use App\Models\NotificationApp;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class NotificationAppFactory extends Factory
{
    protected $model = NotificationApp::class;

    private static array $content = [
        'demande_soumise' => [
            'titres'   => ['Nouvelle demande reçue', 'Demande soumise pour traitement', 'Nouvelle demande à instruire'],
            'messages' => [
                'Une nouvelle demande a été soumise et attend votre traitement.',
                'Une demande vient d\'être soumise par un fonctionnaire de la CEEAC.',
                'Vous avez une nouvelle demande à instruire dans votre espace de validation.',
            ],
        ],
        'demande_validee' => [
            'titres'   => ['Demande approuvée', 'Votre demande a été validée', 'Décision favorable rendue'],
            'messages' => [
                'Votre demande a été approuvée par toutes les instances compétentes.',
                'Excellente nouvelle ! Votre demande vient d\'être validée. Consultez votre espace demandes.',
                'La décision est favorable. Le document officiel sera bientôt disponible.',
            ],
        ],
        'demande_rejetee' => [
            'titres'   => ['Demande rejetée', 'Demande non approuvée', 'Refus de la demande'],
            'messages' => [
                'Votre demande a été rejetée. Consultez les motifs dans votre espace demandes.',
                'Nous regrettons de vous informer que votre demande n\'a pas été approuvée.',
                'Votre demande a fait l\'objet d\'un refus. Vous pouvez soumettre une nouvelle demande.',
            ],
        ],
        'document_genere' => [
            'titres'   => ['Document officiel disponible', 'Votre document est prêt', 'Nouveau document généré'],
            'messages' => [
                'Un document officiel a été généré pour votre demande. Téléchargez-le depuis votre espace.',
                'Le document relatif à votre demande est maintenant disponible au téléchargement.',
                'Le service du protocole a émis un document officiel lié à votre dossier.',
            ],
        ],
        'rappel' => [
            'titres'   => ['Rappel : action requise', 'Rappel de traitement', 'Demande en attente'],
            'messages' => [
                'Une demande est en attente de votre traitement depuis plus de 48 heures.',
                'Vous avez des demandes en cours nécessitant votre attention.',
                'Rappel : plusieurs dossiers sont en attente dans votre file de validation.',
            ],
        ],
        'systeme' => [
            'titres'   => ['Message système CEEAC', 'Information système', 'Mise à jour du portail'],
            'messages' => [
                'Le système a effectué une mise à jour de maintenance. Aucune action requise.',
                'Vos informations de profil ont été mises à jour avec succès.',
                'Le portail CEEAC sera en maintenance le week-end prochain de 00h00 à 06h00.',
            ],
        ],
    ];

    public function definition(): array
    {
        $type      = fake()->randomElement(array_keys(self::$content));
        $data      = self::$content[$type];
        $lu        = fake()->boolean(65);
        $dateEnvoi = fake()->dateTimeBetween('-3 months', 'now');

        return [
            'utilisateur_id' => User::factory(),
            'titre'          => fake()->randomElement($data['titres']),
            'message'        => fake()->randomElement($data['messages']),
            'type'           => $type,
            'data'           => null,
            'date_envoi'     => $dateEnvoi,
            'date_lecture'   => $lu ? fake()->dateTimeBetween($dateEnvoi, 'now') : null,
            'lu'             => $lu,
            'priorite'       => fake()->randomElement(['basse', 'normale', 'normale', 'normale', 'haute']),
        ];
    }

    public function nonLue(): static
    {
        return $this->state(['lu' => false, 'date_lecture' => null]);
    }

    public function lue(): static
    {
        return $this->state(fn(array $attributes) => [
            'lu'           => true,
            'date_lecture' => fake()->dateTimeBetween($attributes['date_envoi'], 'now'),
        ]);
    }
}
