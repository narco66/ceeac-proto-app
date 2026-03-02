<x-app-layout>
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="mb-3"><i class="fas fa-user-shield me-2"></i>Rôles</h1>
            <div class="card">
                <div class="card-body">
                    <form class="row g-3 align-items-end" method="POST" action="{{ route('roles.store') }}">
                        @csrf
                        <div class="col-md-4">
                            <label class="form-label">Nom du rôle</label>
                            <input type="text" name="name" class="form-control" placeholder="Nom du rôle" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Permissions à attribuer</label>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="perm_create_all">
                                <label class="form-check-label fw-semibold" for="perm_create_all">Sélectionner tout</label>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach(($permissions ?? []) as $permission)
                                    <div class="form-check">
                                        <input class="form-check-input perm-create-item" type="checkbox" name="permissions[]" id="perm_create_{{ $permission->id }}" value="{{ $permission->name }}">
                                        <label class="form-check-label" for="perm_create_{{ $permission->id }}">{{ $permission->name }}</label>
                                    </div>
                                @endforeach
                                @if(($permissions ?? collect())->isEmpty())
                                    <span class="text-muted">Aucune permission disponible.</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-12 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>Créer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if(($roles ?? collect())->count())
        <div class="card">
            <div class="card-body table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Permissions</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($roles as $role)
                            <tr>
                                <td>{{ $role->name }}</td>
                                <td>
                                    @forelse($role->permissions as $permission)
                                        <span class="badge bg-light text-dark border me-1 mb-1">{{ $permission->name }}</span>
                                    @empty
                                        <span class="text-muted">Aucune</span>
                                    @endforelse
                                </td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('roles.destroy', $role) }}" onsubmit="return confirm('Supprimer ce rôle ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">Aucun rôle</h5>
            <p class="text-muted">Ajoutez un rôle via le formulaire.</p>
        </div>
    @endif
</x-app-layout>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selectAll = document.getElementById('perm_create_all');
        const items = Array.from(document.querySelectorAll('input.perm-create-item'));
        if (!selectAll || items.length === 0) {
            return;
        }

        const syncMaster = () => {
            selectAll.checked = items.every(cb => cb.checked);
        };

        selectAll.addEventListener('click', (e) => {
            items.forEach(cb => { cb.checked = e.target.checked; });
        });

        items.forEach(cb => {
            cb.addEventListener('click', syncMaster);
        });

        // Initial sync in case certaines permissions sont pré-cochées
        syncMaster();
    });
</script>
@endpush
