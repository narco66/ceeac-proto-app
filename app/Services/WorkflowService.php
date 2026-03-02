<?php

namespace App\Services;

use App\Models\Demande;
use App\Models\Validation;
use App\Models\Fonctionnaire;
use App\Models\DocumentJoint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class WorkflowService
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Initier le workflow de validation pour une demande
     */
    public function initierWorkflow(Demande $demande): void
    {
        $validateurs = $this->getValidateurs($demande->type_demande);

        DB::transaction(function () use ($demande, $validateurs) {
            foreach ($validateurs as $etape => $validateur) {
                Validation::create([
                    'demande_id' => $demande->id,
                    'valideur_id' => $validateur->id,
                    'etape' => $etape,
                    'statut' => Validation::STATUT_EN_ATTENTE,
                ]);
            }
        });
    }

    /**
     * Soumettre une demande
     */
    public function soumettreDemande(Demande $demande): void
    {
        DB::transaction(function () use ($demande) {
            $demande->update([
                'statut' => Demande::STATUT_SOUMISE,
                'date_soumission' => now(),
            ]);

            // Activer la première étape de validation
            $premiereValidation = $demande->validations()->where('etape', 1)->first();
            if ($premiereValidation) {
                $premiereValidation->update(['statut' => Validation::STATUT_EN_ATTENTE]);

                // Notifier le premier validateur
                $this->notificationService->notifierValidation($premiereValidation);
            }
        });
    }

    /**
     * Traiter une validation
     */
    public function traiterValidation(Validation $validation, array $data): void
    {
        DB::transaction(function () use ($validation, $data) {
            // Déterminer le statut de la validation selon la décision
            $nouveauStatut = match ($data['decision']) {
                Validation::DECISION_APPROUVER => Validation::STATUT_APPROUVEE,
                Validation::DECISION_REJETER => Validation::STATUT_REJETEE,
                default => Validation::STATUT_EN_ATTENTE, // en attente de modifications du demandeur
            };

            $validation->update([
                'decision' => $data['decision'],
                'commentaire' => $data['commentaire'] ?? null,
                'motif_rejet' => $data['motif_rejet'] ?? null,
                'statut' => $nouveauStatut,
                'date_validation' => now(),
            ]);

            $demande = $validation->demande;

            if ($data['decision'] === 'approuver') {
                $this->gererApprobation($validation);
            } elseif ($data['decision'] === 'rejeter') {
                $this->gererRejet($validation);
            } else {
                $this->gererDemandeModification($validation);
            }
        });
    }

    /**
     * Remettre en attente les validations restées "en_cours" sans décision (cas d'échec précédent)
     */
    public function debloquerValidationsBloquees(?int $valideurId = null): void
    {
        $query = Validation::where('statut', Validation::STATUT_EN_COURS)
            ->whereNull('decision');

        if ($valideurId) {
            $query->where('valideur_id', $valideurId);
        }

        $bloquees = $query->get();

        foreach ($bloquees as $validation) {
            $validation->update([
                'statut' => Validation::STATUT_EN_ATTENTE,
                'date_validation' => null,
            ]);
        }
    }

    /**
     * Gérer l'approbation d'une validation
     */
    protected function gererApprobation(Validation $validation): void
    {
        $demande = $validation->demande;
        $prochaineValidation = $demande->validations()
            ->where('etape', $validation->etape + 1)
            ->first();

        if ($prochaineValidation) {
            // Passer à l'étape suivante
            $prochaineValidation->update(['statut' => Validation::STATUT_EN_ATTENTE]);
            $demande->update(['statut' => Demande::STATUT_EN_COURS]);

            // Notifier le prochain validateur
            $this->notificationService->notifierValidation($prochaineValidation);
        } else {
            // Toutes les validations sont terminées
            $demande->update([
                'statut' => Demande::STATUT_VALIDEE,
                'date_traitement' => now(),
            ]);

            // Notifier le demandeur
                $this->notificationService->notifierValidationComplete($demande);

                // Générer automatiquement une note verbale pour les demandes éligibles (visa, carte_diplomatique, franchise)
                $documentService = app(\App\Services\DocumentService::class);
                if ($documentService->peutGenererDocument($demande, 'note_verbale')) {
                    $doc = $documentService->genererDocument($demande, 'note_verbale');

                    $disk = Storage::disk('local');
                    $hash = '';
                    $taille = 0;

                    if ($disk->exists($doc['chemin'])) {
                        $cheminAbsolu = $disk->path($doc['chemin']);
                        $hash = hash_file('sha256', $cheminAbsolu);
                        $taille = $disk->size($doc['chemin']);
                    }

                    // Sauvegarder en document joint si le modèle existe
                    if (class_exists(DocumentJoint::class)) {
                        DocumentJoint::create([
                            'demande_id' => $demande->id,
                            'nom_fichier' => $doc['nom'],
                            'nom_original' => $doc['nom'],
                            'chemin' => $doc['chemin'],
                            'type_document' => $doc['type'],
                            'taille' => $taille,
                            'mime_type' => 'application/pdf',
                            'date_upload' => now(),
                            'hash_fichier' => $hash,
                        ]);
                    }
                }
            }
        }

    /**
     * Gérer le rejet d'une validation
     */
    protected function gererRejet(Validation $validation): void
    {
        $demande = $validation->demande;
        $demande->update(['statut' => Demande::STATUT_REJETEE]);

        // Notifier le demandeur
        $this->notificationService->notifierRejet($demande, $validation);
    }

    /**
     * Gérer une demande de modification
     */
    protected function gererDemandeModification(Validation $validation): void
    {
        $demande = $validation->demande;
        $demande->update(['statut' => Demande::STATUT_SOUMISE]);

        // Notifier le demandeur
        $this->notificationService->notifierDemandeModification($demande, $validation);
    }

    /**
     * Validation en urgence par un administrateur (bypass du circuit classique)
     */
    public function validerEnUrgence(Demande $demande, ?Fonctionnaire $validateur = null, array $data = []): void
    {
        DB::transaction(function () use ($demande, $validateur, $data) {
            // Valider toutes les étapes existantes
            $validations = $demande->validations()->get();
            $now = now();

            if ($validations->isEmpty() && $validateur) {
                $validations = collect([
                    Validation::create([
                        'demande_id' => $demande->id,
                        'valideur_id' => $validateur->id,
                        'etape' => 1,
                        'statut' => Validation::STATUT_APPROUVEE,
                        'decision' => Validation::DECISION_APPROUVER,
                        'commentaire' => $data['commentaire'] ?? 'Validation en urgence',
                        'date_validation' => $now,
                    ]),
                ]);
            } else {
                foreach ($validations as $validation) {
                    $validation->update([
                        'statut' => Validation::STATUT_APPROUVEE,
                        'decision' => Validation::DECISION_APPROUVER,
                        'commentaire' => $data['commentaire'] ?? $validation->commentaire,
                        'motif_rejet' => null,
                        'date_validation' => $now,
                    ]);
                }
            }

            // Mettre la demande en validée et enregistrer la date de traitement
            $demande->update([
                'statut' => Demande::STATUT_VALIDEE,
                'date_traitement' => $now,
            ]);

            // Notifier le demandeur
            $this->notificationService->notifierValidationComplete($demande);

            // Générer la note verbale si éligible
            $documentService = app(\App\Services\DocumentService::class);
            if ($documentService->peutGenererDocument($demande, 'note_verbale')) {
                $doc = $documentService->genererDocument($demande, 'note_verbale');

                $disk = Storage::disk('local');
                $hash = '';
                $taille = 0;

                if ($disk->exists($doc['chemin'])) {
                    $cheminAbsolu = $disk->path($doc['chemin']);
                    $hash = hash_file('sha256', $cheminAbsolu);
                    $taille = $disk->size($doc['chemin']);
                }

                if (class_exists(DocumentJoint::class)) {
                    DocumentJoint::create([
                        'demande_id' => $demande->id,
                        'nom_fichier' => $doc['nom'],
                        'nom_original' => $doc['nom'],
                        'chemin' => $doc['chemin'],
                        'type_document' => $doc['type'],
                        'taille' => $taille,
                        'mime_type' => 'application/pdf',
                        'date_upload' => $now,
                        'hash_fichier' => $hash,
                    ]);
                }
            }
        });
    }

    /**
     * Obtenir les validateurs selon le type de demande.
     * Lance une exception explicite si un rôle requis n'est pas attribué à un fonctionnaire.
     * TODO P1 : remplacer par la lecture des workflow_definitions en base de données.
     */
    protected function getValidateurs(string $typeDemande): array
    {
        $agentProtocole = Fonctionnaire::whereHas('user', function ($q) {
            $q->whereHas('roles', fn($r) => $r->where('name', 'agent_protocole'));
        })->first();

        $chefService = Fonctionnaire::whereHas('user', function ($q) {
            $q->whereHas('roles', fn($r) => $r->where('name', 'chef_service'));
        })->first();

        $directeur = Fonctionnaire::whereHas('user', function ($q) {
            $q->whereHas('roles', fn($r) => $r->where('name', 'directeur_protocole'));
        })->first();

        $validateurs = array_filter([
            1 => $agentProtocole,
            2 => $chefService,
            3 => $directeur,
        ]);

        if (empty($validateurs)) {
            throw new \RuntimeException(
                "Aucun validateur trouvé. Veuillez affecter les rôles agent_protocole, chef_service et directeur_protocole à des fonctionnaires."
            );
        }

        return $validateurs;
    }

    /**
     * Vérifier si une demande peut être soumise
     */
    public function peutEtreSoumise(Demande $demande): bool
    {
        return $demande->statut === 'brouillon' &&
               $demande->objet &&
               $demande->type_demande &&
               ($demande->documentsJoints->count() > 0 || $this->documentsOptionnels($demande->type_demande));
    }

    /**
     * Vérifier si les documents sont optionnels pour un type de demande
     */
    protected function documentsOptionnels(string $typeDemande): bool
    {
        return in_array($typeDemande, ['autorisation', 'franchise']);
    }

    /**
     * Obtenir le statut du workflow pour une demande
     */
    public function getStatutWorkflow(Demande $demande): array
    {
        $validations = $demande->validations()->orderBy('etape')->get();
        $etapeActuelle = null;
        $prochainValidateur = null;

        $validationActive = $validations->first(function ($validation) {
            return in_array($validation->statut, [
                Validation::STATUT_EN_COURS,
                Validation::STATUT_EN_ATTENTE,
            ]);
        });

        if ($validationActive) {
            $etapeActuelle = $validationActive->etape;
            $prochainValidateur = $validationActive->validateur;
        }

        return [
            'etape_actuelle' => $etapeActuelle,
            'prochain_validateur' => $prochainValidateur,
            'validations' => $validations,
            'pourcentage_completion' => $this->calculerPourcentageCompletion($validations),
        ];
    }

    /**
     * Calculer le pourcentage de completion du workflow
     */
    protected function calculerPourcentageCompletion($validations): int
    {
        $totalEtapes = $validations->count();
        $etapesCompletees = $validations->where('statut', Validation::STATUT_APPROUVEE)->count();

        return $totalEtapes > 0 ? round(($etapesCompletees / $totalEtapes) * 100) : 0;
    }
}
