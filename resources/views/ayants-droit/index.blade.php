<x-app-layout>
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h1><i class="fas fa-users me-2"></i>Ayants droit</h1>
            <a href="{{ route('ayants-droit.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Nouvel ayant droit
            </a>
        </div>
    </div>

    @if(isset($ayantsDroit) && $ayantsDroit->count())
        <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nom complet</th>
                            <th>Lien de parenté</th>
                            <th>Fonctionnaire</th>
                            <th>Statut</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ayantsDroit as $ayant)
                            <tr>
                                <td>{{ $ayant->nom_complet ?? '-' }}</td>
                                <td>{{ ucfirst($ayant->lien_parente ?? '') }}</td>
                                <td>{{ $ayant->fonctionnaire->nom_complet ?? '-' }}</td>
                                <td><span class="badge bg-{{ ($ayant->statut ?? 'inconnu') === 'actif' ? 'success' : 'secondary' }}">{{ $ayant->statut ?? 'inconnu' }}</span></td>
                                <td class="text-end">
                                    <a href="{{ route('ayants-droit.show', $ayant) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $ayantsDroit->appends(request()->query())->links() }}
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">Aucun ayant droit trouvé</h5>
            <p class="text-muted">Vous pouvez en créer un nouveau pour commencer.</p>
            <a href="{{ route('ayants-droit.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Créer un ayant droit
            </a>
        </div>
    @endif
</x-app-layout>
