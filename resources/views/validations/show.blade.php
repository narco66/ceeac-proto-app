<x-app-layout>
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="fas fa-check-circle me-2"></i>Validation #{{ $validation->id }}</h1>
                <p class="text-muted mb-0">
                    Demande : {{ $validation->demande->numero_demande ?? $validation->demande->id }}
                    &middot; Statut : <span class="badge bg-secondary">{{ $validation->statut }}</span>
                </p>
            </div>
            <a href="{{ route('validations.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i>Détails de la demande</h5>
                </div>
                <div class="card-body">
                    <div class="mb-2"><strong>Objet :</strong><br>{{ $validation->demande->objet ?? '-' }}</div>
                    <div class="mb-2"><strong>Type :</strong><br>{{ $validation->demande->type_demande ?? '-' }}</div>
                    <div class="mb-2"><strong>Statut :</strong><br>{{ $validation->demande->statut ?? '-' }}</div>
                    <div class="mb-2"><strong>Demandeur :</strong><br>{{ $validation->demande->fonctionnaire->nom_complet ?? '-' }}</div>
                    <div class="mb-2"><strong>Soumise le :</strong><br>{{ optional($validation->demande->created_at)->format('d/m/Y H:i') }}</div>
                    @if(($validation->demande->ayantsDroit ?? collect())->count())
                        <div class="mb-2">
                            <strong>Ayants droit :</strong><br>
                            @foreach($validation->demande->ayantsDroit as $ayant)
                                <span class="badge bg-light text-dark border me-1 mb-1">{{ $ayant->nom_complet ?? '-' }} ({{ $ayant->lien_parente ?? '' }})</span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-timeline me-2"></i>Historique des validations</h5>
                </div>
                <div class="card-body">
                    @if(($validation->demande->validations ?? collect())->count())
                        <ul class="list-group list-group-flush">
                            @foreach($validation->demande->validations as $step)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-semibold">Étape {{ $step->etape }} - {{ $step->validateur->nom_complet ?? 'N/A' }}</div>
                                        <div class="text-muted">Statut : {{ $step->statut }} @if($step->commentaire) - {{ $step->commentaire }} @endif</div>
                                        @if($step->date_validation)<small class="text-muted">{{ $step->date_validation->format('d/m/Y H:i') }}</small>@endif
                                    </div>
                                    <span class="badge bg-{{ $step->statut === 'approuvee' ? 'success' : ($step->statut === 'rejetee' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($step->statut) }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted mb-0">Aucune étape enregistrée.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-user me-2"></i>Validateur</h5>
                </div>
                <div class="card-body">
                    <div class="mb-2"><strong>Nom :</strong><br>{{ $validation->validateur->nom_complet ?? '-' }}</div>
                    <div class="mb-2"><strong>Email :</strong><br>{{ $validation->validateur->email ?? '-' }}</div>
                    <div class="mb-2"><strong>Statut :</strong><br>
                        <span class="badge bg-secondary">{{ $validation->statut }}</span>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-tools me-2"></i>Actions</h5>
                </div>
                <div class="card-body">
                    @can('process', $validation)
                        @if($validation->peutEtreTraitee())
                            <form method="POST" action="{{ route('validations.process', $validation) }}">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Décision</label>
                                    <select name="decision" class="form-select" required>
                                        <option value="approuver">Approuver</option>
                                        <option value="rejeter">Rejeter</option>
                                        <option value="demander_modification">Demander une modification</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Commentaire (optionnel)</label>
                                    <textarea name="commentaire" class="form-control" rows="3"></textarea>
                                </div>
                                <button type="submit" class="btn btn-success w-100 mb-2">
                                    <i class="fas fa-check me-2"></i>Valider
                                </button>
                            </form>
                        @else
                            <div class="alert alert-info mb-0">
                                Cette validation ne peut plus être traitée.
                            </div>
                        @endif
                    @else
                        <div class="alert alert-warning mb-0">
                            Vous n'êtes pas autorisé à traiter cette validation.
                        </div>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
