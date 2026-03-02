<?php

namespace Database\Factories;

use App\Models\Demande;
use App\Models\DocumentJoint;
use Illuminate\Database\Eloquent\Factories\Factory;

class DocumentJointFactory extends Factory
{
    protected $model = DocumentJoint::class;

    private static array $typesMimes = [
        'passeport'         => ['application/pdf', 'image/jpeg'],
        'visa'              => ['application/pdf', 'image/jpeg'],
        'lettre_invitation' => ['application/pdf'],
        'acte_naissance'    => ['application/pdf', 'image/jpeg'],
        'carte_identite'    => ['application/pdf', 'image/jpeg'],
        'attestation'       => ['application/pdf'],
        'formulaire'        => ['application/pdf'],
        'contrat'           => ['application/pdf'],
        'note_verbale'      => ['application/pdf'],
        'mandat'            => ['application/pdf'],
    ];

    public function definition(): array
    {
        $type  = fake()->randomElement(array_keys(self::$typesMimes));
        $mimes = self::$typesMimes[$type];
        $mime  = fake()->randomElement($mimes);
        $ext   = match ($mime) {
            'image/jpeg' => 'jpg',
            default      => 'pdf',
        };
        $uuid = fake()->uuid();
        $date = fake()->dateTimeBetween('-6 months', 'now');

        return [
            'demande_id'    => Demande::factory(),
            'nom_fichier'   => $uuid . '.' . $ext,
            'nom_original'  => $type . '_' . $date->format('Ymd') . '.' . $ext,
            'chemin'        => 'documents/' . $date->format('Y/m') . '/' . $uuid . '.' . $ext,
            'type_document' => $type,
            'taille'        => fake()->numberBetween(50000, 8000000),
            'mime_type'     => $mime,
            'date_upload'   => $date,
            'hash_fichier'  => hash('sha256', $uuid . microtime()),
            'statut'        => 'actif',
        ];
    }
}
