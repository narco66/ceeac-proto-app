<x-app-layout>
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-tachometer-alt me-2"></i>Tableau de bord</h1>
                <div>
                    <span class="text-muted">Bienvenue, {{ Auth::user()->name }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques générales (superviseurs uniquement) -->
    @if(!empty($stats))
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Total Demandes</h5>
                            <h2 class="mb-0">{{ $stats['total_demandes'] ?? 0 }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-file-alt fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">En cours</h5>
                            <h2 class="mb-0">{{ $stats['demandes_en_cours'] ?? 0 }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clock fa-2x"></i>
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
                            <h5 class="card-title">Validées</h5>
                            <h2 class="mb-0">{{ $stats['demandes_validees'] ?? 0 }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-check-circle fa-2x"></i>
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
                            <h2 class="mb-0">{{ $stats['demandes_rejetees'] ?? 0 }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-times-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="row">
        <!-- Mes statistiques (fonctionnaire) -->
        @if($fonctionnaire && !empty($mesStats))
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-user me-2"></i>Mes statistiques</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="text-center">
                                <h3 class="text-primary">{{ $mesStats['mes_demandes'] ?? 0 }}</h3>
                                <small class="text-muted">Mes demandes</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <h3 class="text-warning">{{ $mesStats['mes_demandes_en_cours'] ?? 0 }}</h3>
                                <small class="text-muted">En cours</small>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <div class="text-center">
                                <h3 class="text-success">{{ $mesStats['mes_demandes_validees'] ?? 0 }}</h3>
                                <small class="text-muted">Validées</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <h3 class="text-danger">{{ $mesStats['mes_demandes_rejetees'] ?? 0 }}</h3>
                                <small class="text-muted">Rejetées</small>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('demandes.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus me-1"></i>
                            Nouvelle demande
                        </a>
                        <a href="{{ route('demandes.index') }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-list me-1"></i>
                            Voir mes demandes
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Graphique par type de demande (superviseurs uniquement) -->
        @if(!empty($statsParType) && !empty($stats))
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-chart-pie me-2"></i>Demandes par type</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartParType" width="400" height="300"></canvas>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Demandes récentes -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-history me-2"></i>
                        @if($fonctionnaire && empty($stats))
                            Mes demandes récentes
                        @else
                            Demandes récentes
                        @endif
                    </h5>
                </div>
                <div class="card-body">
                    {{-- Pour un fonctionnaire : ses propres demandes. Pour un superviseur : toutes. --}}
                    @php
                        $listeDemandes = ($fonctionnaire && empty($stats))
                            ? $mesDemandesRecentes
                            : $demandesRecentes;
                    @endphp

                    @if($listeDemandes && count($listeDemandes) > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Numéro</th>
                                    <th>Fonctionnaire</th>
                                    <th>Type</th>
                                    <th>Objet</th>
                                    <th>Statut</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($listeDemandes as $demande)
                                <tr>
                                    <td>
                                        <a href="{{ route('demandes.show', $demande) }}" class="text-decoration-none">
                                            {{ $demande->numero_demande }}
                                        </a>
                                    </td>
                                    <td>{{ optional($demande->fonctionnaire)->nom_complet }}</td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ ucfirst(str_replace('_', ' ', $demande->type_demande)) }}
                                        </span>
                                    </td>
                                    <td>{{ Str::limit($demande->objet, 50) }}</td>
                                    <td>
                                        @php
                                            $badgeClass = match($demande->statut) {
                                                'brouillon' => 'secondary',
                                                'soumise'   => 'primary',
                                                'en_cours'  => 'warning',
                                                'validee'   => 'success',
                                                'rejetee'   => 'danger',
                                                'annulee'   => 'dark',
                                                'terminee'  => 'info',
                                                default     => 'secondary'
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $badgeClass }}">
                                            {{ ucfirst($demande->statut) }}
                                        </span>
                                    </td>
                                    <td>{{ $demande->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('demandes.show', $demande) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Aucune demande récente</p>
                        @if($fonctionnaire)
                        <a href="{{ route('demandes.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus me-1"></i> Créer une demande
                        </a>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Notifications récentes -->
    @if($notificationsNonLues->count() > 0)
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-bell me-2"></i>Notifications non lues</h5>
                </div>
                <div class="card-body">
                    @foreach($notificationsNonLues as $notification)
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <i class="{{ $notification->icone }} me-2"></i>
                        <strong>{{ $notification->titre }}</strong><br>
                        {{ $notification->message }}
                        <small class="text-muted d-block mt-1">
                            {{ $notification->date_envoi->diffForHumans() }}
                        </small>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

    @push('scripts')
    @if(!empty($statsParType) && !empty($stats))
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctxType = document.getElementById('chartParType').getContext('2d');
        new Chart(ctxType, {
            type: 'doughnut',
            data: {
                labels: [
                    @foreach($statsParType as $stat)
                        '{{ ucfirst(str_replace("_", " ", $stat->type_demande)) }}',
                    @endforeach
                ],
                datasets: [{
                    data: [
                        @foreach($statsParType as $stat)
                            {{ $stat->count }},
                        @endforeach
                    ],
                    backgroundColor: ['#FF6384','#36A2EB','#FFCE56','#4BC0C0','#9966FF','#FF9F40']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    </script>
    @endif
    @endpush
</x-app-layout>
