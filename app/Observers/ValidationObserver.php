<?php

namespace App\Observers;

use App\Models\Validation;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class ValidationObserver
{
    public function updated(Validation $validation): void
    {
        $dirty = $validation->getDirty();
        if (empty($dirty)) {
            return;
        }

        // Tracer uniquement les décisions métier
        if (isset($dirty['decision']) || isset($dirty['statut'])) {
            $eventType = match($validation->decision) {
                Validation::DECISION_APPROUVER          => 'validation.approved',
                Validation::DECISION_REJETER            => 'validation.rejected',
                Validation::DECISION_DEMANDER_MODIFICATION => 'validation.correction_requested',
                default                                  => 'validation.updated',
            };

            AuditLog::log(
                $eventType,
                $validation,
                array_intersect_key($validation->getOriginal(), $dirty),
                $dirty,
                "Étape {$validation->etape} — demande #{$validation->demande_id}"
            );
        }
    }
}
