<?php

namespace App\Policies;

use App\Models\AyantDroit;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AyantDroitPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'chef_service', 'agent_protocole']) || $user->fonctionnaire;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, AyantDroit $ayantDroit): bool
    {
        // Un fonctionnaire peut voir ses propres ayants droit
        if ($user->fonctionnaire && $user->fonctionnaire->id === $ayantDroit->fonctionnaire_id) {
            return true;
        }

        // Les administrateurs et agents du protocole peuvent voir tous les ayants droit
        return $user->hasAnyRole(['admin', 'chef_service', 'agent_protocole']);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'chef_service', 'agent_protocole']) || $user->fonctionnaire;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, AyantDroit $ayantDroit): bool
    {
        // Un fonctionnaire peut modifier ses propres ayants droit
        if ($user->fonctionnaire && $user->fonctionnaire->id === $ayantDroit->fonctionnaire_id) {
            return true;
        }

        // Les administrateurs peuvent modifier tous les ayants droit
        return $user->hasAnyRole(['admin', 'chef_service']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, AyantDroit $ayantDroit): bool
    {
        // Un fonctionnaire peut supprimer ses propres ayants droit
        if ($user->fonctionnaire && $user->fonctionnaire->id === $ayantDroit->fonctionnaire_id) {
            return true;
        }

        // Les administrateurs peuvent supprimer tous les ayants droit
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, AyantDroit $ayantDroit): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, AyantDroit $ayantDroit): bool
    {
        return $user->hasRole('admin');
    }
}
