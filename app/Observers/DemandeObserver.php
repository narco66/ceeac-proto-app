<?php

namespace App\Observers;

use App\Models\Demande;
use App\Models\AuditLog;
use App\Models\HistoriqueDemande;
use Illuminate\Support\Facades\Auth;

class DemandeObserver
{
    public function created(Demande $demande): void
    {
        HistoriqueDemande::create([
            'demande_id'  => $demande->id,
            'action'      => HistoriqueDemande::ACTION_CREATION,
            'auteur_id'   => Auth::id(),
            'statut_apres' => $demande->statut,
            'commentaire' => "Demande {$demande->numero_demande} créée.",
            'created_at'  => now(),
        ]);

        AuditLog::log('demande.created', $demande, [], $demande->toArray());
    }

    public function updated(Demande $demande): void
    {
        $dirty = $demande->getDirty();
        if (empty($dirty)) {
            return;
        }

        $action = HistoriqueDemande::ACTION_MODIF;
        if (isset($dirty['statut'])) {
            $action = match($dirty['statut']) {
                Demande::STATUT_SOUMISE  => HistoriqueDemande::ACTION_SOUMISSION,
                Demande::STATUT_VALIDEE  => HistoriqueDemande::ACTION_VALIDATION,
                Demande::STATUT_REJETEE  => HistoriqueDemande::ACTION_REJET,
                Demande::STATUT_ANNULEE  => HistoriqueDemande::ACTION_ANNULATION,
                default                  => HistoriqueDemande::ACTION_MODIF,
            };
        }

        HistoriqueDemande::create([
            'demande_id'   => $demande->id,
            'action'       => $action,
            'auteur_id'    => Auth::id(),
            'statut_avant' => $demande->getOriginal('statut'),
            'statut_apres' => $demande->statut,
            'created_at'   => now(),
        ]);

        AuditLog::log(
            'demande.updated',
            $demande,
            array_intersect_key($demande->getOriginal(), $dirty),
            $dirty
        );
    }

    public function deleted(Demande $demande): void
    {
        AuditLog::log('demande.deleted', $demande, $demande->toArray());
    }
}
