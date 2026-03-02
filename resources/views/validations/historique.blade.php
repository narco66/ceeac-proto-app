<x-app-layout>

    {{-- ── En-tête ── --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-history fa-lg me-3 text-primary"></i>
            <div>
                <h1 class="h4 mb-0">Historique des validations</h1>
                <p class="text-muted small mb-0">Vos décisions passées (approuvées / rejetées).</p>
            </div>
        </div>
        <a href="{{ route('validations.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i>Retour aux validations
        </a>
    </div>

    {{-- ── Filtres ── --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">

                <div class="col-auto">
                    <label for="mois" class="form-label small fw-semibold mb-1">Mois</label>
                    <select name="mois" id="mois" class="form-select form-select-sm">
                        <option value="">Tous les mois</option>
                        @foreach(range(1, 12) as $m)
                            <option value="{{ $m }}" @selected(request('mois') == $m)>
                                {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-auto">
                    <label for="annee" class="form-label small fw-semibold mb-1">Année</label>
                    <select name="annee" id="annee" class="form-select form-select-sm">
                        <option value="">Toutes les années</option>
                        @foreach(range(date('Y'), date('Y') - 5) as $y)
                            <option value="{{ $y }}" @selected(request('annee') == $y)>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-auto d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-filter me-1"></i>Filtrer
                    </button>
                    <a href="{{ route('validations.historique') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-times me-1"></i>Réinitialiser
                    </a>
                </div>

            </form>
        </div>
    </div>

    {{-- ── Tableau ── --}}
    <div class="card shadow-sm">
        <div class="card-header bg-white border-bottom d-flex align-items-center justify-content-between py-3">
            <h6 class="mb-0"><i class="fas fa-list me-2 text-muted"></i>Résultats</h6>
            <span class="badge bg-secondary">{{ $validations->total() }} validation(s)</span>
        </div>
        <div class="card-body p-0">

            @if($validations->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                    <p class="mb-0">Aucune validation dans l'historique pour les filtres sélectionnés.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Demande</th>
                                <th>Type</th>
                                <th class="text-center">Étape</th>
                                <th class="text-center">Décision</th>
                                <th>Date</th>
                                <th>Commentaire</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($validations as $validation)
                                <tr>
                                    {{-- Demande --}}
                                    <td class="ps-3">
                                        <a href="{{ route('demandes.show', $validation->demande) }}"
                                           class="fw-semibold text-decoration-none font-monospace">
                                            {{ $validation->demande->numero_demande }}
                                        </a>
                                        <div class="text-muted small mt-1">
                                            <i class="fas fa-user me-1"></i>
                                            {{ optional($validation->demande->fonctionnaire)->nom_complet ?? '—' }}
                                        </div>
                                    </td>

                                    {{-- Type de demande --}}
                                    <td class="text-nowrap">
                                        @php
                                            $typeIcons = [
                                                'visa'              => 'fa-stamp',
                                                'carte_diplomatique'=> 'fa-id-card',
                                                'autorisation'      => 'fa-file-signature',
                                                'franchise'         => 'fa-box-open',
                                                'immatriculation'   => 'fa-car',
                                            ];
                                            $icon = $typeIcons[$validation->demande->type_demande] ?? 'fa-file-alt';
                                        @endphp
                                        <i class="fas {{ $icon }} me-1 text-muted"></i>
                                        {{ ucfirst(str_replace('_', ' ', $validation->demande->type_demande)) }}
                                    </td>

                                    {{-- Étape --}}
                                    <td class="text-center">
                                        <span class="badge rounded-pill bg-light text-dark border">
                                            Étape {{ $validation->etape }}
                                        </span>
                                    </td>

                                    {{-- Décision --}}
                                    <td class="text-center">
                                        @if($validation->statut === 'approuvee')
                                            <span class="badge bg-success">
                                                <i class="fas fa-check me-1"></i>Approuvée
                                            </span>
                                        @elseif($validation->statut === 'rejetee')
                                            <span class="badge bg-danger">
                                                <i class="fas fa-times me-1"></i>Rejetée
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">{{ $validation->statut }}</span>
                                        @endif
                                    </td>

                                    {{-- Date --}}
                                    <td class="text-nowrap text-muted small">
                                        @if($validation->date_validation)
                                            <i class="fas fa-calendar-alt me-1"></i>
                                            {{ $validation->date_validation->format('d/m/Y') }}
                                            <div class="text-muted" style="font-size:.75rem">
                                                {{ $validation->date_validation->format('H:i') }}
                                            </div>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>

                                    {{-- Commentaire --}}
                                    <td class="text-muted small" style="max-width:220px">
                                        @php $note = $validation->commentaire ?? $validation->motif_rejet ?? null; @endphp
                                        @if($note)
                                            <span title="{{ $note }}" data-bs-toggle="tooltip">
                                                {{ \Illuminate\Support\Str::limit($note, 60) }}
                                            </span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if($validations->hasPages())
                    <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center py-2 px-3">
                        <small class="text-muted">
                            Affichage {{ $validations->firstItem() }}–{{ $validations->lastItem() }}
                            sur {{ $validations->total() }}
                        </small>
                        {{ $validations->withQueryString()->links() }}
                    </div>
                @endif

            @endif
        </div>
    </div>

    {{-- Activation des tooltips Bootstrap --}}
    @push('scripts')
    <script>
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
            new bootstrap.Tooltip(el);
        });
    </script>
    @endpush

</x-app-layout>
