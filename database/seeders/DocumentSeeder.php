<?php

namespace Database\Seeders;

use App\Models\Demande;
use App\Models\DocumentJoint;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Crée des documents joints (pièces fournies par les demandeurs)
 * et des documents générés (note verbale, récépissé, etc.) pour les
 * demandes finalisées.
 *
 * documents_joints   : 1-3 par demande soumise/en_cours/validee/rejetee/terminee
 * documents_generes  : 1 par demande validee/terminee
 */
class DocumentSeeder extends Seeder
{
    private array $typeDocParType = [
        'visa'               => ['passeport', 'lettre_invitation', 'formulaire'],
        'carte_diplomatique' => ['passeport', 'carte_identite', 'attestation'],
        'autorisation'       => ['passeport', 'lettre_invitation', 'mandat'],
        'franchise'          => ['formulaire', 'contrat', 'attestation'],
        'immatriculation'    => ['formulaire', 'carte_identite', 'contrat'],
    ];

    private array $typeModeles = ['note_verbale', 'lettre_immigration', 'recepisse'];

    public function run(): void
    {
        $totalJoints  = 0;
        $totalGeneres = 0;

        // Demandes nécessitant des pièces jointes
        $statuts = ['soumise', 'en_cours', 'validee', 'rejetee', 'terminee'];

        Demande::whereIn('statut', $statuts)->get()->each(
            function (Demande $demande) use (&$totalJoints) {
                $types = $this->typeDocParType[$demande->type_demande]
                    ?? ['formulaire', 'attestation'];

                $count = rand(1, min(3, count($types)));
                $selectedTypes = array_slice(
                    array_unique(array_merge(
                        [$types[0]],
                        array_slice($types, 1)
                    )),
                    0,
                    $count
                );

                foreach ($selectedTypes as $typeDoc) {
                    $uuid = Str::uuid();
                    $ext  = 'pdf';
                    $date = Carbon::parse($demande->date_soumission ?? now());

                    DocumentJoint::create([
                        'demande_id'    => $demande->id,
                        'nom_fichier'   => $uuid . '.' . $ext,
                        'nom_original'  => $typeDoc . '_' . $date->format('Ymd') . '.' . $ext,
                        'chemin'        => 'documents/' . $date->format('Y/m') . '/' . $uuid . '.' . $ext,
                        'type_document' => $typeDoc,
                        'taille'        => rand(80000, 5000000),
                        'mime_type'     => 'application/pdf',
                        'date_upload'   => $date->addHours(rand(1, 48)),
                        'hash_fichier'  => hash('sha256', $uuid),
                        'statut'        => 'actif',
                    ]);

                    $totalJoints++;
                }
            }
        );

        // Documents générés pour les demandes validées/terminées
        $adminUser = User::where('email', 'admin@ceeac.int')->first();

        Demande::whereIn('statut', ['validee', 'terminee'])->get()->each(
            function (Demande $demande) use ($adminUser, &$totalGeneres) {
                $typeModele = $this->resolveModele($demande->type_demande);
                $annee      = Carbon::parse($demande->date_traitement ?? now())->format('Y');
                $numero     = $typeModele === 'note_verbale' ? 'NV' : ($typeModele === 'recepisse' ? 'RC' : 'LI');
                $numero    .= '/' . $annee . '/' . str_pad($demande->id, 4, '0', STR_PAD_LEFT);
                $uuid       = Str::uuid();

                \App\Models\DocumentGenere::create([
                    'demande_id'    => $demande->id,
                    'type_modele'   => $typeModele,
                    'numero'        => $numero,
                    'fichier_path'  => 'documents_generes/' . $annee . '/' . $uuid . '.pdf',
                    'signe'         => (bool) fake()->boolean(75),
                    'checksum'      => hash('sha256', $uuid),
                    'generated_by'  => $adminUser?->id,
                    'date_generation' => Carbon::parse($demande->date_traitement ?? now()),
                ]);

                $totalGeneres++;
            }
        );

        $this->command->info("DocumentSeeder : {$totalJoints} pièces jointes + {$totalGeneres} documents générés.");
    }

    private function resolveModele(string $typeDemande): string
    {
        return match ($typeDemande) {
            'visa'               => 'note_verbale',
            'autorisation'       => 'lettre_immigration',
            'carte_diplomatique' => 'recepisse',
            'franchise'          => 'note_verbale',
            'immatriculation'    => 'recepisse',
            default              => 'note_verbale',
        };
    }
}
