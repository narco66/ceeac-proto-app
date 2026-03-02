<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Nettoyage des notifications tous les dimanches à 2h du matin
        $schedule->command('notifications:cleanup')->weekly()->sundays()->at('02:00');

        // Envoi des rappels tous les jours à 9h du matin
        $schedule->command('reminders:send')->dailyAt('09:00');

        // Sauvegarde de la base de données tous les jours à 1h du matin
        $schedule->command('backup:run --only-db')->dailyAt('01:00');
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
