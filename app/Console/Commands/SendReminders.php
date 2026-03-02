<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Demande;
use App\Models\Validation;
use App\Services\NotificationService;

class SendReminders extends Command
{
    protected $signature = 'reminders:send';
    protected $description = 'Envoyer des rappels pour les demandes en attente';

    public function handle(NotificationService $notificationService)
    {
        $this->info('Envoi des rappels en cours...');

        // Rappels pour les validations en attente depuis plus de 3 jours
        $validationsEnAttente = Validation::where('statut', 'en_attente')
            ->where('created_at', '<', now()->subDays(3))
            ->with(['validateur.user', 'demande'])
            ->get();

        foreach ($validationsEnAttente as $validation) {
            $message = "Rappel: La demande {$validation->demande->numero_demande} attend votre validation depuis " .
                      $validation->created_at->diffForHumans() . ".";

            $notificationService->notifierRappel(
                $validation->validateur->user,
                $message,
                ['validation_id' => $validation->id]
            );
        }

        $this->info(count($validationsEnAttente) . ' rappels envoyés pour les validations.');

        // Rappels pour les demandes en cours depuis plus de 7 jours
        $demandesEnCours = Demande::where('statut', 'en_cours')
            ->where('date_soumission', '<', now()->subDays(7))
            ->with(['fonctionnaire.user'])
            ->get();

        foreach ($demandesEnCours as $demande) {
            $message = "Votre demande {$demande->numero_demande} est en cours de traitement depuis " .
                      $demande->date_soumission->diffForHumans() . ".";

            $notificationService->notifierRappel(
                $demande->fonctionnaire->user,
                $message,
                ['demande_id' => $demande->id]
            );
        }

        $this->info(count($demandesEnCours) . ' rappels envoyés pour les demandes en cours.');
        $this->info('Envoi des rappels terminé.');
    }
}
