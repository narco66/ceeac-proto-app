<x-app-layout>
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="fas fa-users-cog me-2"></i>Utilisateurs</h1>
                <p class="text-muted mb-0">Gérer les comptes, rôles et permissions.</p>
            </div>
            @if(Route::has('users.create'))
                <a href="{{ route('users.create') }}" class="btn btn-primary">
                    <i class="fas fa-user-plus me-2"></i>Nouvel utilisateur
                </a>
            @endif
        </div>
    </div>

    @if(($users ?? collect())->count())
        <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Rôles</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @forelse($user->roles as $role)
                                        <span class="badge bg-secondary">{{ $role->name }}</span>
                                    @empty
                                        <span class="text-muted">Aucun rôle</span>
                                    @endforelse
                                </td>
                                <td class="text-end">
                                    <div class="btn-group" role="group">
                                        @if(Route::has('users.edit'))
                                            <a class="btn btn-sm btn-outline-primary" href="{{ route('users.edit', $user) }}">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endif
                                        @if(Route::has('users.destroy'))
                                            <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Supprimer cet utilisateur ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger" type="submit">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-3">
                    {{ $users->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">Aucun utilisateur</h5>
            <p class="text-muted">Créez un compte pour commencer.</p>
            @if(Route::has('users.create'))
                <a href="{{ route('users.create') }}" class="btn btn-primary">
                    <i class="fas fa-user-plus me-2"></i>Créer un utilisateur
                </a>
            @endif
        </div>
    @endif
</x-app-layout>
