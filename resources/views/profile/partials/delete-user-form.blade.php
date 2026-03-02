<p class="text-muted small mb-4">
    Une fois votre compte supprimé, toutes ses ressources et données seront définitivement effacées.
    Veuillez télécharger les informations que vous souhaitez conserver avant de procéder.
</p>

<button
    type="button"
    class="btn btn-danger"
    data-bs-toggle="modal"
    data-bs-target="#confirmDeleteModal"
>
    <i class="fas fa-user-times me-2"></i>Supprimer mon compte
</button>

{{-- ── Modal de confirmation ── --}}
<div
    class="modal fade"
    id="confirmDeleteModal"
    tabindex="-1"
    aria-labelledby="confirmDeleteModalLabel"
    aria-hidden="true"
    @if($errors->userDeletion->isNotEmpty()) data-open="true" @endif
>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header border-bottom border-danger">
                <h5 class="modal-title text-danger" id="confirmDeleteModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>Confirmer la suppression
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>

            <div class="modal-body">
                <p class="mb-3">
                    Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible.
                    Toutes vos données seront définitivement effacées. Veuillez entrer votre mot de passe pour confirmer.
                </p>

                <form method="post" action="{{ route('profile.destroy') }}" id="deleteAccountForm">
                    @csrf
                    @method('delete')

                    <div class="mb-3">
                        <label for="delete_password" class="form-label fw-semibold">Mot de passe</label>
                        <input
                            id="delete_password"
                            type="password"
                            name="password"
                            class="form-control @if($errors->userDeletion->has('password')) is-invalid @endif"
                            placeholder="Entrez votre mot de passe"
                            autocomplete="current-password"
                        >
                        @if ($errors->userDeletion->has('password'))
                            <div class="invalid-feedback">{{ $errors->userDeletion->first('password') }}</div>
                        @endif
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Annuler
                </button>
                <button type="submit" form="deleteAccountForm" class="btn btn-danger">
                    <i class="fas fa-trash me-2"></i>Supprimer définitivement
                </button>
            </div>

        </div>
    </div>
</div>

{{-- Rouvre le modal si des erreurs de validation existent --}}
@if($errors->userDeletion->isNotEmpty())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
        modal.show();
    });
</script>
@endif
