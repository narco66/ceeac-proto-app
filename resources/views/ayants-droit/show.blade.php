<x-app-layout>
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="fas fa-user me-2"></i>{{ $ayantDroit->nom_complet ?? 'Ayant droit' }}</h1>
                <p class="text-muted mb-0">
                    {{ ucfirst($ayantDroit->lien_parente ?? '') }}
                    @if($ayantDroit->statut ?? false)
                        &middot; <span class="badge bg-{{ ($ayantDroit->statut === 'actif') ? 'success' : 'secondary' }}">{{ $ayantDroit->statut }}</span>
                    @endif
                </p>
            </div>
            @if($ayantDroit?->id)
                <div class="d-flex gap-2">
                    <a href="{{ route('ayants-droit.edit', ['ayants_droit' => $ayantDroit->id]) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Modifier
                    </a>
                    <a href="{{ route('ayants-droit.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Retour
                    </a>
                </div>
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-md-5">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-id-card me-2"></i>Informations</h5>
                </div>
                <div class="card-body">
                    <div class="mb-2"><strong>Nom complet :</strong><br>{{ $ayantDroit->nom_complet ?? '-' }}</div>
                    <div class="mb-2"><strong>Lien de parenté :</strong><br>{{ ucfirst($ayantDroit->lien_parente ?? '-') }}</div>
                    <div class="mb-2"><strong>Statut :</strong><br>
                        <span class="badge bg-{{ ($ayantDroit->statut ?? 'inconnu') === 'actif' ? 'success' : 'secondary' }}">{{ $ayantDroit->statut ?? 'inconnu' }}</span>
                    </div>
                    <div class="mb-2"><strong>Fonctionnaire :</strong><br>{{ $ayantDroit->fonctionnaire->nom_complet ?? '-' }}</div>
                    <div class="mb-2"><strong>Créé le :</strong><br>{{ optional($ayantDroit->created_at)->format('d/m/Y H:i') }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i>Demandes associées</h5>
                </div>
                <div class="card-body">
                    @if(($demandes ?? collect())->count())
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Numéro</th>
                                        <th>Objet</th>
                                        <th>Statut</th>
                                        <th>Date</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($demandes as $demande)
                                        <tr>
                                            <td>{{ $demande->numero_demande ?? $demande->id }}</td>
                                            <td>{{ Str::limit($demande->objet ?? '-', 40) }}</td>
                                            <td>
                                                <span class="badge bg-secondary">{{ ucfirst($demande->statut ?? '-') }}</span>
                                            </td>
                                            <td>{{ optional($demande->created_at)->format('d/m/Y H:i') }}</td>
                                            <td class="text-end">
                                                <a href="{{ route('demandes.show', $demande) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        {{ $demandes->appends(request()->query())->links() }}
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                            <p class="text-muted mb-0">Aucune demande associée.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
