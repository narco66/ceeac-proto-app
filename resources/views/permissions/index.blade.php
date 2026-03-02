<x-app-layout>
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h1><i class="fas fa-key me-2"></i>Permissions</h1>
            <form class="d-flex gap-2" method="POST" action="{{ route('permissions.store') }}">
                @csrf
                <input type="text" name="name" class="form-control" placeholder="Nom de la permission" required>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>Créer
                </button>
            </form>
        </div>
    </div>

    @if(($permissions ?? collect())->count())
        <div class="card">
            <div class="card-body table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($permissions as $permission)
                            <tr>
                                <td>{{ $permission->name }}</td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('permissions.destroy', $permission) }}" onsubmit="return confirm('Supprimer cette permission ?');">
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
            <h5 class="text-muted">Aucune permission</h5>
            <p class="text-muted">Ajoutez une permission via le formulaire.</p>
        </div>
    @endif
</x-app-layout>
