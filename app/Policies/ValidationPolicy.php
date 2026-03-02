<?php

namespace App\Policies;

use App\Models\Validation;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ValidationPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'chef_service', 'agent_protocole']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Validation $validation): bool
    {
        // Le validateur assigné peut toujours voir sa validation (quel que soit le statut)
        if ($user->fonctionnaire && $user->fonctionnaire->id === $validation->valideur_id) {
            return true;
        }

        // Tous les rôles de supervision et d'instruction peuvent voir toutes les validations
        return $user->hasAnyRole([
            'admin',
            'secretaire_general',
            'directeur_protocole',
            'chef_service',
            'agent_protocole',
        ]);
    }

    /**
     * Determine whether the user can process the validation.
     */
    public function process(User $user, Validation $validation): bool
    {
        // Seul le validateur assigné peut traiter la validation
        if ($user->fonctionnaire && $user->fonctionnaire->id === $validation->valideur_id) {
            return $validation->peutEtreTraitee();
        }

        // Fallback : autoriser le rôle correspondant à l'étape si le valideur est indisponible/désaligné
        if ($user->hasRole('admin')) {
            return $validation->peutEtreTraitee();
        }

        if ($user->hasRole('agent_protocole') && $validation->etape === 1) {
            return $validation->peutEtreTraitee();
        }

        if ($user->hasRole('chef_service') && $validation->etape >= 2) {
            return $validation->peutEtreTraitee();
        }

        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Validation $validation): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Validation $validation): bool
    {
        return $user->hasRole('admin');
    }
}
