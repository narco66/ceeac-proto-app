<?php

namespace App\Policies;

use App\Models\Fonctionnaire;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class FonctionnairePolicy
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
    public function view(User $user, Fonctionnaire $fonctionnaire): bool
    {
        // Un fonctionnaire peut voir son propre profil
        if ($user->fonctionnaire && $user->fonctionnaire->id === $fonctionnaire->id) {
            return true;
        }

        // Les administrateurs et agents du protocole peuvent voir tous les profils
        return $user->hasAnyRole(['admin', 'chef_service', 'agent_protocole']);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'chef_service']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Fonctionnaire $fonctionnaire): bool
    {
        // Un fonctionnaire peut modifier son propre profil (limité)
        if ($user->fonctionnaire && $user->fonctionnaire->id === $fonctionnaire->id) {
            return true;
        }

        // Les administrateurs peuvent modifier tous les profils
        return $user->hasAnyRole(['admin', 'chef_service']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Fonctionnaire $fonctionnaire): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Fonctionnaire $fonctionnaire): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Fonctionnaire $fonctionnaire): bool
    {
        return $user->hasRole('admin');
    }
}
