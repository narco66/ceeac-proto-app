<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Fonctionnaire;

class GenerateMatricules extends Command
{
    protected $signature = 'matricules:generate';
    protected $description = 'Générer les matricules manquants pour les fonctionnaires';

    public function handle()
    {
        $this->info('Génération des matricules manquants...');

        $fonctionnaires = Fonctionnaire::whereNull('matricule')->get();

        if ($fonctionnaires->isEmpty()) {
            $this->info('Aucun matricule manquant.');
            return;
        }

        $count = 0;
        foreach ($fonctionnaires as $fonctionnaire) {
            $fonctionnaire->matricule = Fonctionnaire::generateMatricule();
            $fonctionnaire->save();
            $count++;
        }

        $this->info("$count matricules générés avec succès.");
    }
}
