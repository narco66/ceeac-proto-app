<x-app-layout>
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-file-alt me-2"></i>Mes demandes</h1>
                @can('demandes.create')
                <a href="{{ route('demandes.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>
                    Nouvelle demande
                </a>
                @endcan
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('demandes.index') }}">
                <div class="row">
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="search" class="form-label">Recherche</label>
                            <input type="text" class="form-control" id="search" name="search"
                                   value="{{ request('search') }}" placeholder="Numéro, objet...">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label for="type_demande" class="form-label">Type</label>
                            <select class="form-select" id="type_demande" name="type_demande">
                                <option value="">Tous</option>
                                @foreach($typesDemande as $value => $label)
                                <option value="{{ $value }}" {{ request('type_demande') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label for="statut" class="form-label">Statut</label>
                            <select class="form-select" id="statut" name="statut">
                                <option value="">Tous</option>
                                @foreach($statuts as $value => $label)
                                <option value="{{ $value }}" {{ request('statut') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label for="priorite" class="form-label">Priorité</label>
                            <select class="form-select" id="priorite" name="priorite">
                                <option value="">Toutes</option>
                                @foreach($priorites as $value => $label)
                                <option value="{{ $value }}" {{ request('priorite') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="fas fa-search"></i> Filtrer
                                </button>
                                <a href="{{ route('demandes.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i> Reset
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des demandes -->
    <div class="card">
        <div class="card-body">
            @if($demandes->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'numero_demande', 'sort_direction' => request('sort_direction') === 'asc' ? 'desc' : 'asc']) }}"
                                   class="text-decoration-none">
                                    Numéro
                                    @if(request('sort_by') === 'numero_demande')
                                        <i class="fas fa-sort-{{ request('sort_direction') === 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </a>
                            </th>
                            <th>Type</th>
                            <th>Objet</th>
                            <th>Bénéficiaires</th>
                            <th>Statut</th>
                            <th>Priorité</th>
                            <th>
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'date_soumission', 'sort_direction' => request('sort_direction') === 'asc' ? 'desc' : 'asc']) }}"
                                   class="text-decoration-none">
                                    Date soumission
                                    @if(request('sort_by') === 'date_soumission')
                                        <i class="fas fa-sort-{{ request('sort_direction') === 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </a>
                            </th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($demandes as $demande)
                        <tr>
                            <td>
                                <a href="{{ route('demandes.show', $demande) }}" class="text-decoration-none fw-bold">
                                    {{ $demande->numero_demande }}
                                </a>
                            </td>
                            <td>
                                <span class="badge bg-secondary">
                                    {{ ucfirst(str_replace('_', ' ', $demande->type_demande)) }}
                                </span>
                                @if($demande->sous_type_demande)
                                <br>
                                <small class="text-muted">{{ ucfirst(str_replace('_', ' ', $demande->sous_type_demande)) }}</small>
                                @endif
                            </td>
                            <td>{{ Str::limit($demande->objet, 50) }}</td>
                            <td>
                                <span class="badge bg-info">{{ $demande->fonctionnaire->nom_complet }}</span>
                                @if($demande->ayantsDroit->count() > 0)
                                <br>
                                @foreach($demande->ayantsDroit as $ayant)
                                <span class="badge bg-light text-dark">{{ $ayant->nom_complet }}</span>
                                @endforeach
                                @endif
                            </td>
                            <td>
                                @php
                                    $badgeClass = match($demande->statut) {
                                        'brouillon' => 'secondary',
                                        'soumise' => 'primary',
                                        'en_cours' => 'warning',
                                        'validee' => 'success',
                                        'rejetee' => 'danger',
                                        'terminee' => 'info',
                                        default => 'secondary'
                                    };
                                @endphp
                                <span class="badge bg-{{ $badgeClass }}">
                                    {{ ucfirst($demande->statut) }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $prioriteClass = match($demande->priorite) {
                                        'basse' => 'secondary',
                                        'normale' => 'primary',
                                        'haute' => 'warning',
                                        'urgente' => 'danger',
                                        default => 'secondary'
                                    };
                                @endphp
                                <span class="badge bg-{{ $prioriteClass }}">
                                    {{ ucfirst($demande->priorite) }}
                                </span>
                            </td>
                            <td>
                                {{ $demande->date_soumission ? $demande->date_soumission->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('demandes.show', $demande) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @can('update', $demande)
                                    @if($demande->peutEtreModifiee())
                                    <a href="{{ route('demandes.edit', $demande) }}"
                                       class="btn btn-sm btn-outline-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @endif
                                    @endcan
                                    @can('delete', $demande)
                                    @if($demande->peutEtreSupprimee())
                                    <form method="POST" action="{{ route('demandes.destroy', $demande) }}"
                                          class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette demande ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $demandes->appends(request()->query())->links() }}
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Aucune demande trouvée</h5>
                <p class="text-muted">Vous n'avez pas encore créé de demande.</p>
                @can('demandes.create')
                <a href="{{ route('demandes.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>
                    Créer ma première demande
                </a>
                @endcan
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
