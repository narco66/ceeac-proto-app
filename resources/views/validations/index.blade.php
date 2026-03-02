<x-app-layout>
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-check-circle me-2"></i>Validations à traiter</h1>
                <a href="{{ route('validations.historique') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-history me-2"></i>
                    Historique
                </a>
            </div>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">En attente</h5>
                            <h2 class="mb-0">{{ $stats['en_attente'] }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clock fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">En cours</h5>
                            <h2 class="mb-0">{{ $stats['en_cours'] }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-cogs fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Approuvées</h5>
                            <h2 class="mb-0">{{ $stats['approuvees'] }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-check fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Rejetées</h5>
                            <h2 class="mb-0">{{ $stats['rejetees'] }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-times fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('validations.index') }}">
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="statut" class="form-label">Statut</label>
                            <select class="form-select" id="statut" name="statut">
                                <option value="">Tous</option>
                                <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                <option value="en_cours" {{ request('statut') == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                <option value="approuvee" {{ request('statut') == 'approuvee' ? 'selected' : '' }}>Approuvée</option>
                                <option value="rejetee" {{ request('statut') == 'rejetee' ? 'selected' : '' }}>Rejetée</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="type_demande" class="form-label">Type de demande</label>
                            <select class="form-select" id="type_demande" name="type_demande">
                                <option value="">Tous</option>
                                <option value="visa" {{ request('type_demande') == 'visa' ? 'selected' : '' }}>Visa</option>
                                <option value="carte_diplomatique" {{ request('type_demande') == 'carte_diplomatique' ? 'selected' : '' }}>Carte Diplomatique</option>
                                <option value="autorisation" {{ request('type_demande') == 'autorisation' ? 'selected' : '' }}>Autorisation</option>
                                <option value="franchise" {{ request('type_demande') == 'franchise' ? 'selected' : '' }}>Franchise</option>
                                <option value="immatriculation" {{ request('type_demande') == 'immatriculation' ? 'selected' : '' }}>Immatriculation</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="fas fa-search"></i> Filtrer
                                </button>
                                <a href="{{ route('validations.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i> Reset
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des validations -->
    <div class="card">
        <div class="card-body">
            @if($validations->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Étape</th>
                            <th>Demande</th>
                            <th>Demandeur</th>
                            <th>Type</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($validations as $validation)
                        <tr>
                            <td>
                                <span class="badge bg-info">Étape {{ $validation->etape }}</span>
                            </td>
                            <td>
                                <a href="{{ route('demandes.show', $validation->demande) }}"
                                   class="text-decoration-none">
                                    {{ $validation->demande->numero_demande }}
                                </a>
                                <br>
                                <small class="text-muted">{{ Str::limit($validation->demande->objet, 40) }}</small>
                            </td>
                            <td>{{ $validation->demande->fonctionnaire->nom_complet }}</td>
                            <td>
                                <span class="badge bg-secondary">
                                    {{ ucfirst(str_replace('_', ' ', $validation->demande->type_demande)) }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $statutClass = match($validation->statut) {
                                        'en_attente' => 'warning',
                                        'en_cours' => 'primary',
                                        'approuvee' => 'success',
                                        'rejetee' => 'danger',
                                        default => 'secondary'
                                    };
                                @endphp
                                <span class="badge bg-{{ $statutClass }}">
                                    {{ ucfirst(str_replace('_', ' ', $validation->statut)) }}
                                </span>
                            </td>
                            <td>{{ $validation->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('validations.show', $validation) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($validation->statut === 'en_attente')
                                    <form method="POST" action="{{ route('validations.prendre', $validation) }}"
                                          class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success"
                                                title="Prendre en charge">
                                            <i class="fas fa-hand-paper"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $validations->appends(request()->query())->links() }}
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-clipboard-check fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Aucune validation à traiter</h5>
                <p class="text-muted">Toutes les validations ont été traitées.</p>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
