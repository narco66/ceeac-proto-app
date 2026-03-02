<x-app-layout>

    {{-- ── En-tête de page ── --}}
    <div class="d-flex align-items-center mb-4">
        <i class="fas fa-user-cog fa-lg me-3 text-primary"></i>
        <div>
            <h1 class="h4 mb-0">Mon profil</h1>
            <p class="text-muted small mb-0">Gérez vos informations personnelles et la sécurité de votre compte.</p>
        </div>
    </div>

    <div class="row g-4">

        {{-- Informations du profil --}}
        <div class="col-12 col-xl-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0"><i class="fas fa-id-card me-2 text-primary"></i>Informations du profil</h5>
                    <p class="text-muted small mb-0 mt-1">Mettez à jour votre nom et votre adresse e-mail.</p>
                </div>
                <div class="card-body">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>
        </div>

        {{-- Changer le mot de passe --}}
        <div class="col-12 col-xl-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0"><i class="fas fa-lock me-2 text-warning"></i>Mot de passe</h5>
                    <p class="text-muted small mb-0 mt-1">Utilisez un mot de passe long et aléatoire pour sécuriser votre compte.</p>
                </div>
                <div class="card-body">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
        </div>

        {{-- Suppression du compte --}}
        <div class="col-12 col-xl-8">
            <div class="card shadow-sm border-danger">
                <div class="card-header bg-white border-bottom border-danger py-3">
                    <h5 class="mb-0 text-danger"><i class="fas fa-user-times me-2"></i>Zone de danger</h5>
                    <p class="text-muted small mb-0 mt-1">La suppression est irréversible. Toutes vos données seront définitivement effacées.</p>
                </div>
                <div class="card-body">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
