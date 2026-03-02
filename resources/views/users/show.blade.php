<x-app-layout>
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="fas fa-user me-2"></i>{{ $user->name }}</h1>
                <p class="text-muted mb-0">{{ $user->email }}</p>
            </div>
            <div class="d-flex gap-2">
                @if(Route::has('users.edit'))
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Modifier
                    </a>
                @endif
                @if(Route::has('users.index'))
                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Retour
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-id-card me-2"></i>Informations</h5>
                </div>
                <div class="card-body">
                    <div class="mb-2"><strong>Nom :</strong><br>{{ $user->name }}</div>
                    <div class="mb-2"><strong>Email :</strong><br>{{ $user->email }}</div>
                    <div class="mb-2"><strong>Créé le :</strong><br>{{ optional($user->created_at)->format('d/m/Y H:i') }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-user-shield me-2"></i>Rôles</h5>
                </div>
                <div class="card-body">
                    @forelse($user->roles as $role)
                        <span class="badge bg-secondary me-1">{{ $role->name }}</span>
                    @empty
                        <p class="text-muted mb-0">Aucun rôle attribué.</p>
                    @endforelse
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-key me-2"></i>Permissions directes</h5>
                </div>
                <div class="card-body" style="max-height: 260px; overflow-y: auto;">
                    @forelse($user->permissions as $permission)
                        <span class="badge bg-light text-dark border me-1 mb-1">{{ $permission->name }}</span>
                    @empty
                        <p class="text-muted mb-0">Aucune permission directe.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
