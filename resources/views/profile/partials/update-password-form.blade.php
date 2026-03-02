<form method="post" action="{{ route('password.update') }}">
    @csrf
    @method('put')

    {{-- Mot de passe actuel --}}
    <div class="mb-3">
        <label for="update_password_current_password" class="form-label fw-semibold">Mot de passe actuel</label>
        <input
            id="update_password_current_password"
            type="password"
            name="current_password"
            class="form-control @if($errors->updatePassword->has('current_password')) is-invalid @endif"
            autocomplete="current-password"
        >
        @if ($errors->updatePassword->has('current_password'))
            <div class="invalid-feedback">{{ $errors->updatePassword->first('current_password') }}</div>
        @endif
    </div>

    {{-- Nouveau mot de passe --}}
    <div class="mb-3">
        <label for="update_password_password" class="form-label fw-semibold">Nouveau mot de passe</label>
        <input
            id="update_password_password"
            type="password"
            name="password"
            class="form-control @if($errors->updatePassword->has('password')) is-invalid @endif"
            autocomplete="new-password"
        >
        @if ($errors->updatePassword->has('password'))
            <div class="invalid-feedback">{{ $errors->updatePassword->first('password') }}</div>
        @endif
    </div>

    {{-- Confirmation du mot de passe --}}
    <div class="mb-3">
        <label for="update_password_password_confirmation" class="form-label fw-semibold">Confirmer le mot de passe</label>
        <input
            id="update_password_password_confirmation"
            type="password"
            name="password_confirmation"
            class="form-control @if($errors->updatePassword->has('password_confirmation')) is-invalid @endif"
            autocomplete="new-password"
        >
        @if ($errors->updatePassword->has('password_confirmation'))
            <div class="invalid-feedback">{{ $errors->updatePassword->first('password_confirmation') }}</div>
        @endif
    </div>

    {{-- Actions --}}
    <div class="d-flex align-items-center gap-3">
        <button type="submit" class="btn btn-warning">
            <i class="fas fa-key me-2"></i>Mettre à jour
        </button>

        @if (session('status') === 'password-updated')
            <span class="text-success small">
                <i class="fas fa-check-circle me-1"></i>Mot de passe mis à jour.
            </span>
        @endif
    </div>
</form>
