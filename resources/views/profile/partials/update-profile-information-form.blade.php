<form id="send-verification" method="post" action="{{ route('verification.send') }}">
    @csrf
</form>

<form method="post" action="{{ route('profile.update') }}">
    @csrf
    @method('patch')

    {{-- Nom --}}
    <div class="mb-3">
        <label for="name" class="form-label fw-semibold">Nom complet</label>
        <input
            id="name"
            type="text"
            name="name"
            class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $user->name) }}"
            required
            autofocus
            autocomplete="name"
        >
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Email --}}
    <div class="mb-3">
        <label for="email" class="form-label fw-semibold">Adresse e-mail</label>
        <input
            id="email"
            type="email"
            name="email"
            class="form-control @error('email') is-invalid @enderror"
            value="{{ old('email', $user->email) }}"
            required
            autocomplete="username"
        >
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="mt-2">
                <p class="text-muted small mb-1">
                    <i class="fas fa-exclamation-triangle text-warning me-1"></i>
                    Votre adresse e-mail n'est pas vérifiée.
                </p>
                <button form="send-verification" class="btn btn-link btn-sm p-0 text-decoration-underline">
                    Cliquez ici pour renvoyer l'e-mail de vérification.
                </button>

                @if (session('status') === 'verification-link-sent')
                    <p class="mt-1 text-success small">
                        <i class="fas fa-check-circle me-1"></i>
                        Un nouveau lien de vérification a été envoyé à votre adresse e-mail.
                    </p>
                @endif
            </div>
        @endif
    </div>

    {{-- Actions --}}
    <div class="d-flex align-items-center gap-3">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save me-2"></i>Enregistrer
        </button>

        @if (session('status') === 'profile-updated')
            <span class="text-success small">
                <i class="fas fa-check-circle me-1"></i>Modifications enregistrées.
            </span>
        @endif
    </div>
</form>
