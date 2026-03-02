<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rules\Password;
use App\Models\User;
use App\Models\Demande;
use App\Models\Validation;
use App\Observers\DemandeObserver;
use App\Observers\ValidationObserver;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Pagination en français
        \Illuminate\Pagination\Paginator::defaultView('custom.pagination');

        // Politique de mot de passe (CdC §VI-2) : min 8 car., maj, chiffre, symbole
        // uncompromised() activé uniquement en production (évite un appel HIBP externe en CI/tests)
        Password::defaults(function () {
            $rule = Password::min(8)->mixedCase()->numbers()->symbols();
            return app()->isProduction() ? $rule->uncompromised() : $rule;
        });

        // Gate : l'admin (DSI) bypass toutes les vérifications d'accès applicatives
        Gate::before(function (User $user, string $ability) {
            return $user->hasRole('admin') ? true : null;
        });

        // Observers d'audit — traçabilité CdC §VI-4
        Demande::observe(DemandeObserver::class);
        Validation::observe(ValidationObserver::class);
    }
}
