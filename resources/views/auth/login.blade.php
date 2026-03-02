<x-guest-layout>

    {{-- Message de statut (ex: lien réinitialisation envoyé) --}}
    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Flash error global --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <h6 class="fw-semibold mb-4 text-muted text-center" style="letter-spacing:.04em;">
        <i class="fas fa-sign-in-alt me-2 text-primary"></i>Connexion
    </h6>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <div class="mb-3">
            <label for="email" class="form-label fw-semibold small">Adresse e-mail</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0">
                    <i class="fas fa-envelope text-muted" style="font-size:.85rem;"></i>
                </span>
                <input
                    id="email"
                    type="email"
                    name="email"
                    class="form-control border-start-0 @error('email') is-invalid @enderror"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="utilisateur@ceeac-eccas.org"
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Mot de passe --}}
        <div class="mb-3">
            <label for="password" class="form-label fw-semibold small">Mot de passe</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0">
                    <i class="fas fa-lock text-muted" style="font-size:.85rem;"></i>
                </span>
                <input
                    id="password"
                    type="password"
                    name="password"
                    class="form-control border-start-0 @error('password') is-invalid @enderror"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                >
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Se souvenir --}}
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="form-check mb-0">
                <input id="remember_me" type="checkbox" name="remember" class="form-check-input">
                <label for="remember_me" class="form-check-label small text-muted">Se souvenir de moi</label>
            </div>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="small text-decoration-none text-primary">
                    Mot de passe oublié ?
                </a>
            @endif
        </div>

        {{-- Bouton de connexion --}}
        <div class="d-grid">
            <button type="submit" class="btn btn-primary fw-semibold" style="letter-spacing:.04em;">
                <i class="fas fa-sign-in-alt me-2"></i>Se connecter
            </button>
        </div>

    </form>

</x-guest-layout>
