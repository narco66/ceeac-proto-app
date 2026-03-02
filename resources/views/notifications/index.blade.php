<x-app-layout>
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h1><i class="fas fa-bell me-2"></i>Notifications</h1>
            <div class="d-flex gap-2">
                <form method="POST" action="{{ route('notifications.toutes-lues') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-success">
                        <i class="fas fa-check-double me-2"></i>Tout marquer comme lu
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-bg-primary">
                <div class="card-body">
                    <h6 class="mb-1 text-uppercase">Total</h6>
                    <h3 class="mb-0">{{ ($stats ?? [])['total'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-bg-warning">
                <div class="card-body">
                    <h6 class="mb-1 text-uppercase">Non lues</h6>
                    <h3 class="mb-0">{{ ($stats ?? [])['non_lues'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-bg-success">
                <div class="card-body">
                    <h6 class="mb-1 text-uppercase">Aujourd'hui</h6>
                    <h3 class="mb-0">{{ ($stats ?? [])['aujourd_hui'] ?? 0 }}</h3>
                </div>
            </div>
        </div>
    </div>

    @if(($notifications ?? collect())->count())
        <div class="card">
            <div class="card-body">
                <div class="list-group">
                    @foreach($notifications as $notification)
                        <div class="list-group-item d-flex justify-content-between align-items-start {{ $notification->lu ? '' : 'bg-light' }}">
                            <div>
                                <div class="fw-bold">{{ $notification->titre ?? 'Notification' }}</div>
                                <div class="text-muted">{{ $notification->message ?? '' }}</div>
                                <small class="text-muted">{{ optional($notification->date_envoi)->format('d/m/Y H:i') }}</small>
                            </div>
                            <div class="d-flex gap-2">
                                @if(!$notification->lu)
                                    <form method="POST" action="{{ route('notifications.marquer-lue', $notification) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-primary" title="Marquer comme lue">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('notifications.destroy', $notification) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer" onclick="return confirm('Supprimer cette notification ?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-3">
                    {{ $notifications->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">Aucune notification</h5>
            <p class="text-muted">Vous n'avez pas encore de notifications.</p>
        </div>
    @endif
</x-app-layout>
