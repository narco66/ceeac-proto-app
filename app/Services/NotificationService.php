<?php

namespace App\Services;

use App\Models\Demande;
use App\Models\Validation;
use App\Models\NotificationApp;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * Notifier la création d'une demande
     */
    public function notifierCreationDemande(Demande $demande): void
    {
        $this->creerNotification(
            $demande->fonctionnaire->user,
            'Demande créée',
            "Votre demande {$demande->numero_demande} a été créée avec succès.",
            NotificationApp::TYPE_DEMANDE_SOUMISE,
            ['demande_id' => $demande->id]
        );
    }

    /**
     * Notifier une validation en attente
     */
    public function notifierValidation(Validation $validation): void
    {
        $demande = $validation->demande;
        $validateur = $validation->validateur;

        // Guard : le validateur doit exister et avoir un compte utilisateur
        if (!$validateur || !$validateur->user) {
            Log::warning("notifierValidation: validateur introuvable pour validation #{$validation->id}");
            return;
        }

        $this->creerNotification(
            $validateur->user,
            'Nouvelle validation',
            "Une nouvelle demande ({$demande->numero_demande}) nécessite votre validation.",
            NotificationApp::TYPE_DEMANDE_SOUMISE,
            ['validation_id' => $validation->id, 'demande_id' => $demande->id],
            NotificationApp::PRIORITE_HAUTE
        );

        // Envoyer un email également
        try {
            Mail::to($validateur->email)->send(
                new \App\Mail\ValidationRequise($validation)
            );
        } catch (\Exception $e) {
            Log::error('Erreur envoi email validation: ' . $e->getMessage());
        }
    }

    /**
     * Notifier la validation complète d'une demande
     */
    public function notifierValidationComplete(Demande $demande): void
    {
        $this->creerNotification(
            $demande->fonctionnaire->user,
            'Demande validée',
            "Votre demande {$demande->numero_demande} a été validée avec succès.",
            NotificationApp::TYPE_DEMANDE_VALIDEE,
            ['demande_id' => $demande->id],
            NotificationApp::PRIORITE_HAUTE
        );

        // Envoyer un email également
        try {
            Mail::to($demande->fonctionnaire->email)->send(
                new \App\Mail\DemandeValidee($demande)
            );
        } catch (\Exception $e) {
            Log::error('Erreur envoi email validation complète: ' . $e->getMessage());
        }
    }

    /**
     * Notifier le rejet d'une demande
     */
    public function notifierRejet(Demande $demande, Validation $validation): void
    {
        $this->creerNotification(
            $demande->fonctionnaire->user,
            'Demande rejetée',
            "Votre demande {$demande->numero_demande} a été rejetée. Motif: {$validation->motif_rejet}",
            NotificationApp::TYPE_DEMANDE_REJETEE,
            ['demande_id' => $demande->id, 'validation_id' => $validation->id],
            NotificationApp::PRIORITE_URGENTE
        );

        // Envoyer un email également
        try {
            Mail::to($demande->fonctionnaire->email)->send(
                new \App\Mail\DemandeRejetee($demande, $validation)
            );
        } catch (\Exception $e) {
            Log::error('Erreur envoi email rejet: ' . $e->getMessage());
        }
    }

    /**
     * Notifier une demande de modification
     */
    public function notifierDemandeModification(Demande $demande, Validation $validation): void
    {
        $this->creerNotification(
            $demande->fonctionnaire->user,
            'Modification demandée',
            "Des modifications sont demandées pour votre demande {$demande->numero_demande}. Commentaire: {$validation->commentaire}",
            NotificationApp::TYPE_DEMANDE_SOUMISE,
            ['demande_id' => $demande->id, 'validation_id' => $validation->id],
            NotificationApp::PRIORITE_HAUTE
        );
    }

    /**
     * Notifier la génération d'un document
     */
    public function notifierDocumentGenere(Demande $demande, string $typeDocument): void
    {
        $this->creerNotification(
            $demande->fonctionnaire->user,
            'Document généré',
            "Le document {$typeDocument} pour votre demande {$demande->numero_demande} a été généré.",
            NotificationApp::TYPE_DOCUMENT_GENERE,
            ['demande_id' => $demande->id, 'type_document' => $typeDocument]
        );
    }

    /**
     * Notifier un rappel
     */
    public function notifierRappel(User $user, string $message, array $data = []): void
    {
        $this->creerNotification(
            $user,
            'Rappel',
            $message,
            NotificationApp::TYPE_RAPPEL,
            $data,
            NotificationApp::PRIORITE_NORMALE
        );
    }

    /**
     * Notifier un message système
     */
    public function notifierSysteme(User $user, string $titre, string $message, array $data = []): void
    {
        $this->creerNotification(
            $user,
            $titre,
            $message,
            NotificationApp::TYPE_SYSTEME,
            $data,
            NotificationApp::PRIORITE_NORMALE
        );
    }

    /**
     * Créer une notification
     */
    protected function creerNotification(
        User $user,
        string $titre,
        string $message,
        string $type,
        array $data = [],
        string $priorite = NotificationApp::PRIORITE_NORMALE
    ): NotificationApp {
        return NotificationApp::create([
            'utilisateur_id' => $user->id,
            'titre' => $titre,
            'message' => $message,
            'type' => $type,
            'data' => $data,
            'priorite' => $priorite,
            'date_envoi' => now(),
        ]);
    }

    /**
     * Marquer toutes les notifications comme lues pour un utilisateur
     */
    public function marquerToutesLues(User $user): void
    {
        NotificationApp::where('utilisateur_id', $user->id)
            ->where('lu', false)
            ->update([
                'lu' => true,
                'date_lecture' => now(),
            ]);
    }

    /**
     * Supprimer les anciennes notifications
     */
    public function nettoyerNotifications(): void
    {
        // Supprimer les notifications lues de plus de 30 jours
        NotificationApp::where('lu', true)
            ->where('date_lecture', '<', now()->subDays(30))
            ->delete();

        // Supprimer les notifications non lues de plus de 90 jours
        NotificationApp::where('lu', false)
            ->where('date_envoi', '<', now()->subDays(90))
            ->delete();
    }

    /**
     * Obtenir les statistiques de notifications pour un utilisateur
     */
    public function getStatistiques(User $user): array
    {
        return [
            'total' => NotificationApp::where('utilisateur_id', $user->id)->count(),
            'non_lues' => NotificationApp::where('utilisateur_id', $user->id)
                ->where('lu', false)->count(),
            'aujourd_hui' => NotificationApp::where('utilisateur_id', $user->id)
                ->whereDate('date_envoi', today())->count(),
            'cette_semaine' => NotificationApp::where('utilisateur_id', $user->id)
                ->whereBetween('date_envoi', [now()->startOfWeek(), now()->endOfWeek()])
                ->count(),
        ];
    }
}
