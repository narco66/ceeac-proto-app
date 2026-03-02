<x-app-layout>
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-user-tie me-2"></i>Fonctionnaires</h1>
                @can('fonctionnaires.create')
                <a href="{{ route('fonctionnaires.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>
                    Nouveau fonctionnaire
                </a>
                @endcan
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('fonctionnaires.index') }}">
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="search" class="form-label">Recherche</label>
                            <input type="text" class="form-control" id="search" name="search"
                                   value="{{ request('search') }}" placeholder="Nom, prénom, matricule, email...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="direction" class="form-label">Direction</label>
                            <select class="form-select" id="direction" name="direction">
                                <option value="">Toutes</option>
                                @foreach($directions as $direction)
                                <option value="{{ $direction }}" {{ request('direction') == $direction ? 'selected' : '' }}>
                                    {{ $direction }}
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
                                <option value="actif" {{ request('statut') == 'actif' ? 'selected' : '' }}>Actif</option>
                                <option value="inactif" {{ request('statut') == 'inactif' ? 'selected' : '' }}>Inactif</option>
                                <option value="suspendu" {{ request('statut') == 'suspendu' ? 'selected' : '' }}>Suspendu</option>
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
                                <a href="{{ route('fonctionnaires.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i> Reset
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des fonctionnaires -->
    <div class="card">
        <div class="card-body">
            @if($fonctionnaires->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'nom', 'sort_direction' => request('sort_direction') === 'asc' ? 'desc' : 'asc']) }}"
                                   class="text-decoration-none">
                                    Nom complet
                                    @if(request('sort_by') === 'nom')
                                        <i class="fas fa-sort-{{ request('sort_direction') === 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </a>
                            </th>
                            <th>Matricule</th>
                            <th>Email</th>
                            <th>Poste</th>
                            <th>Direction</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($fonctionnaires as $fonctionnaire)
                        <tr>
                            <td>
                                @if($fonctionnaire->photo)
                                <img src="{{ Storage::url($fonctionnaire->photo) }}"
                                     class="rounded-circle" width="40" height="40">
                                @else
                                <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center"
                                     style="width: 40px; height: 40px;">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('fonctionnaires.show', $fonctionnaire) }}"
                                   class="text-decoration-none fw-bold">
                                    {{ $fonctionnaire->nom_complet }}
                                </a>
                            </td>
                            <td>{{ $fonctionnaire->matricule }}</td>
                            <td>{{ $fonctionnaire->email }}</td>
                            <td>{{ $fonctionnaire->poste }}</td>
                            <td>{{ $fonctionnaire->direction }}</td>
                            <td>
                                @php
                                    $statutClass = match($fonctionnaire->statut) {
                                        'actif' => 'success',
                                        'inactif' => 'secondary',
                                        'suspendu' => 'danger',
                                        default => 'secondary'
                                    };
                                @endphp
                                <span class="badge bg-{{ $statutClass }}">
                                    {{ ucfirst($fonctionnaire->statut) }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('fonctionnaires.show', $fonctionnaire) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @can('fonctionnaires.edit')
                                    <a href="{{ route('fonctionnaires.edit', $fonctionnaire) }}"
                                       class="btn btn-sm btn-outline-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @endcan
                                    @can('fonctionnaires.toggle-status')
                                    <form method="POST" action="{{ route('fonctionnaires.toggle-status', $fonctionnaire) }}"
                                          class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-info"
                                                title="Changer le statut">
                                            <i class="fas fa-toggle-{{ $fonctionnaire->statut === 'actif' ? 'off' : 'on' }}"></i>
                                        </button>
                                    </form>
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
                {{ $fonctionnaires->appends(request()->query())->links() }}
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-user-friends fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Aucun fonctionnaire trouvé</h5>
                <p class="text-muted">Aucun fonctionnaire ne correspond à vos critères de recherche.</p>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
