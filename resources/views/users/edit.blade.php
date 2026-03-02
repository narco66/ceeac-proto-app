<x-app-layout>
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-user-edit me-2"></i>Modifier l'utilisateur</h1>
                @if(Route::has('users.index'))
                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Retour
                    </a>
                @endif
            </div>
        </div>
    </div>

    @if(Route::has('users.update'))
    <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-id-card me-2"></i>Informations</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Nom</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nouveau mot de passe (optionnel)</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirmer le mot de passe</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-user-shield me-2"></i>Rôles</h5>
                    </div>
                    <div class="card-body">
                        @php $userRoles = $user->roles->pluck('name')->toArray(); @endphp
                        @forelse(($roles ?? []) as $role)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="roles[]" id="role_{{ $role->id }}"
                                       value="{{ $role->name }}"
                                       {{ in_array($role->name, old('roles', $userRoles)) ? 'checked' : '' }}>
                                <label class="form-check-label" for="role_{{ $role->id }}">{{ $role->name }}</label>
                            </div>
                        @empty
                            <p class="text-muted mb-0">Aucun rôle disponible.</p>
                        @endforelse
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-key me-2"></i>Permissions (optionnel)</h5>
                    </div>
                    <div class="card-body" style="max-height: 240px; overflow-y: auto;">
                        @php $userPerms = $user->permissions->pluck('name')->toArray(); @endphp
                        @forelse(($permissions ?? []) as $permission)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]" id="perm_{{ $permission->id }}"
                                       value="{{ $permission->name }}"
                                       {{ in_array($permission->name, old('permissions', $userPerms)) ? 'checked' : '' }}>
                                <label class="form-check-label" for="perm_{{ $permission->id }}">{{ $permission->name }}</label>
                            </div>
                        @empty
                            <p class="text-muted mb-0">Aucune permission disponible.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                <i class="fas fa-times me-2"></i>Annuler
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-2"></i>Enregistrer
            </button>
        </div>
    </form>
    @else
        <div class="alert alert-warning">La route users.update est manquante.</div>
    @endif
</x-app-layout>
