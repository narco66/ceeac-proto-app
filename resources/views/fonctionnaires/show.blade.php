<x-app-layout>
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="fas fa-user-tie me-2"></i>{{ $fonctionnaire->nom_complet ?? 'Fonctionnaire' }}</h1>
                <p class="text-muted mb-0">{{ $fonctionnaire->poste ?? '' }} @if($fonctionnaire->direction) &middot; {{ $fonctionnaire->direction }} @endif</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('fonctionnaires.edit', $fonctionnaire) }}" class="btn btn-warning">
                    <i class="fas fa-edit me-2"></i>Modifier
                </a>
                <a href="{{ route('fonctionnaires.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour
                </a>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-bg-primary">
                <div class="card-body">
                    <h6 class="mb-1 text-uppercase">Demandes totales</h6>
                    <h3 class="mb-0">{{ ($stats ?? [])['total_demandes'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-info">
                <div class="card-body">
                    <h6 class="mb-1 text-uppercase">En cours</h6>
                    <h3 class="mb-0">{{ ($stats ?? [])['demandes_en_cours'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-success">
                <div class="card-body">
                    <h6 class="mb-1 text-uppercase">Validées</h6>
                    <h3 class="mb-0">{{ ($stats ?? [])['demandes_validees'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-danger">
                <div class="card-body">
                    <h6 class="mb-1 text-uppercase">Rejetées</h6>
                    <h3 class="mb-0">{{ ($stats ?? [])['demandes_rejetees'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-id-card me-2"></i>Informations</h5>
                </div>
                <div class="card-body">
                    <div class="mb-2"><strong>Matricule :</strong><br>{{ $fonctionnaire->matricule ?? '-' }}</div>
                    <div class="mb-2"><strong>Email :</strong><br>{{ $fonctionnaire->email ?? '-' }}</div>
                    <div class="mb-2"><strong>Téléphone :</strong><br>{{ $fonctionnaire->telephone ?? '-' }}</div>
                    <div class="mb-2"><strong>Direction :</strong><br>{{ $fonctionnaire->direction ?? '-' }}</div>
                    <div class="mb-2"><strong>Adresse :</strong><br>{{ $fonctionnaire->adresse ?? '-' }}</div>
                    <div class="mb-2"><strong>Statut :</strong><br>
                        <span class="badge bg-{{ ($fonctionnaire->statut ?? 'inconnu') === 'actif' ? 'success' : 'secondary' }}">{{ $fonctionnaire->statut ?? 'inconnu' }}</span>
                    </div>
                    <div class="mb-2"><strong>Créé le :</strong><br>{{ optional($fonctionnaire->created_at)->format('d/m/Y H:i') }}</div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-users me-2"></i>Ayants droit ({{ ($stats ?? [])['total_ayants_droit'] ?? 0 }})</h5>
                </div>
                <div class="card-body">
                    @if(($fonctionnaire->ayantsDroit ?? collect())->count())
                        <ul class="list-group list-group-flush">
                            @foreach($fonctionnaire->ayantsDroit as $ayant)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>{{ $ayant->nom_complet ?? '-' }} <small class="text-muted">({{ $ayant->lien_parente ?? '' }})</small></span>
                                    <span class="badge bg-{{ ($ayant->statut ?? 'inconnu') === 'actif' ? 'success' : 'secondary' }}">{{ $ayant->statut ?? 'inconnu' }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted mb-0">Aucun ayant droit actif.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i>Demandes récentes</h5>
                </div>
                <div class="card-body">
                    @if(($demandesRecentes ?? collect())->count())
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Objet</th>
                                        <th>Statut</th>
                                        <th>Date</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($demandesRecentes as $demande)
                                        <tr>
                                            <td>{{ $demande->numero_demande ?? $demande->id }}</td>
                                            <td>{{ Str::limit($demande->objet ?? '-', 50) }}</td>
                                            <td><span class="badge bg-secondary">{{ $demande->statut ?? '-' }}</span></td>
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
                    @else
                        <p class="text-muted mb-0">Aucune demande récente.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
