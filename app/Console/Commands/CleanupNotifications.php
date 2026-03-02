<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\NotificationService;

class CleanupNotifications extends Command
{
    protected $signature = 'notifications:cleanup';
    protected $description = 'Nettoyer les anciennes notifications';

    public function handle(NotificationService $notificationService)
    {
        $this->info('Nettoyage des notifications en cours...');

        $notificationService->nettoyerNotifications();

        $this->info('Nettoyage terminé avec succès.');
    }
}
