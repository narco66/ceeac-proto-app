<?php

namespace App\Policies;

use App\Models\Demande;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DemandePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('demandes.index');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Demande $demande): bool
    {
        // Un fonctionnaire peut voir ses propres demandes
        if ($user->fonctionnaire && $user->fonctionnaire->id === $demande->fonctionnaire_id) {
            return true;
        }

        // Les rôles de supervision peuvent voir toutes les demandes
        return $user->hasAnyRole(['admin', 'chef_service', 'agent_protocole', 'directeur_protocole', 'secretaire_general']);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('demandes.create') && $user->fonctionnaire;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Demande $demande): bool
    {
        // Un fonctionnaire peut modifier ses propres demandes si elles sont modifiables
        if ($user->fonctionnaire && $user->fonctionnaire->id === $demande->fonctionnaire_id) {
            return true;
        }

        // Les administrateurs peuvent modifier toutes les demandes
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Demande $demande): bool
    {
        // Un fonctionnaire peut supprimer ses propres demandes si elles sont supprimables
        if ($user->fonctionnaire && $user->fonctionnaire->id === $demande->fonctionnaire_id) {
            return true;
        }

        // Les administrateurs peuvent supprimer toutes les demandes
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Demande $demande): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Demande $demande): bool
    {
        return $user->hasRole('admin');
    }
}
