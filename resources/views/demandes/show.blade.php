<x-app-layout>
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>
                    <i class="fas fa-file-alt me-2"></i>
                    Demande {{ $demande->numero_demande }}
                </h1>
                <div class="d-flex gap-2">
                    @can('update', $demande)
                    @if($demande->statut === 'brouillon')
                    <form method="POST" action="{{ route('demandes.soumettre', $demande) }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success"
                                onclick="return confirm('ÃŠtes-vous sÃ»r de vouloir soumettre cette demande ?')">
                            <i class="fas fa-paper-plane me-2"></i>
                            Soumettre
                        </button>
                    </form>
                    @endif
                    @if($demande->peutEtreModifiee())
                    <a href="{{ route('demandes.edit', $demande) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>
                        Modifier
                    </a>
                    @endif
                    @if($demande->peutEtreSupprimee())
                    <form method="POST" action="{{ route('demandes.destroy', $demande) }}" class="d-inline"
                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette demande ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="fas fa-trash me-2"></i>
                            Supprimer
                        </button>
                    </form>
                    @endif
                    @endcan
                    <a href="{{ route('demandes.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>
                        Retour
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <!-- Informations générales -->
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-info-circle me-2"></i>Informations générales</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Numéro de demande:</strong><br>
                            {{ $demande->numero_demande }}
                        </div>
                        <div class="col-md-6">
                            <strong>Type de demande:</strong><br>
                            <span class="badge bg-secondary">
                                {{ ucfirst(str_replace('_', ' ', $demande->type_demande)) }}
                            </span>
                            @if($demande->sous_type_demande)
                            <br><small class="text-muted">{{ ucfirst(str_replace('_', ' ', $demande->sous_type_demande)) }}</small>
                            @endif
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <strong>Objet:</strong><br>
                            {{ $demande->objet }}
                        </div>
                    </div>
                    @if($demande->description)
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <strong>Description:</strong><br>
                            {{ $demande->description }}
                        </div>
                    </div>
                    @endif
                    <hr>
                    <div class="row">
                        <div class="col-md-4">
                            <strong>Priorité:</strong><br>
                            @php
                                $prioriteClass = match($demande->priorite) {
                                    'basse' => 'secondary',
                                    'normale' => 'primary',
                                    'haute' => 'warning',
                                    'urgente' => 'danger',
                                    default => 'secondary'
                                };
                            @endphp
                            <span class="badge bg-{{ $prioriteClass }}">
                                {{ ucfirst($demande->priorite) }}
                            </span>
                        </div>
                        <div class="col-md-4">
                            <strong>Statut:</strong><br>
                            @php
                                $statutClass = match($demande->statut) {
                                    'brouillon' => 'secondary',
                                    'soumise' => 'primary',
                                    'en_cours' => 'warning',
                                    'validee' => 'success',
                                    'rejetee' => 'danger',
                                    'terminee' => 'info',
                                    default => 'secondary'
                                };
                            @endphp
                            <span class="badge bg-{{ $statutClass }}">
                                {{ ucfirst($demande->statut) }}
                            </span>
                        </div>
                        <div class="col-md-4">
                            <strong>Date de soumission:</strong><br>
                            {{ $demande->date_soumission ? $demande->date_soumission->format('d/m/Y H:i') : 'Non soumise' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bénéficiaires -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5><i class="fas fa-users me-2"></i>Bénéficiaires</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Demandeur:</strong><br>
                            <span class="badge bg-info">{{ $demande->fonctionnaire->nom_complet }}</span>
                        </div>
                        <div class="col-md-6">
                            <strong>Ayants droit concernés:</strong><br>
                            @if($demande->ayantsDroit->count() > 0)
                            @foreach($demande->ayantsDroit as $ayant)
                            <span class="badge bg-light text-dark me-1">
                                {{ $ayant->nom_complet }} ({{ ucfirst($ayant->lien_parente) }})
                            </span>
                            @endforeach
                            @else
                            <span class="text-muted">Aucun ayant droit</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Documents joints -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5><i class="fas fa-paperclip me-2"></i>Documents joints</h5>
                </div>
                <div class="card-body">
                    @if($demande->documentsJoints->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Nom du fichier</th>
                                    <th>Taille</th>
                                    <th>Date d'upload</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($demande->documentsJoints as $document)
                                <tr>
                                    <td>{{ $document->type_document }}</td>
                                    <td>{{ $document->nom_original }}</td>
                                    <td>{{ $document->taille_formattee }}</td>
                                    <td>{{ $document->date_upload->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('documents-joints.download', $document) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-download"></i>
                                        </a>
                                        @can('update', $demande)
                                        @if($demande->peutEtreModifiee())
                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                onclick="supprimerDocument({{ $document->id }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        @endif
                                        @endcan
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-3">
                        <i class="fas fa-folder-open fa-2x text-muted mb-2"></i>
                        <p class="text-muted">Aucun document joint</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Workflow de validation -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5><i class="fas fa-route me-2"></i>Processus de validation</h5>
                </div>
                <div class="card-body">
                    @if($demande->validations->count() > 0)
                    <div class="timeline">
                        @foreach($demande->validations as $validation)
                        <div class="timeline-item">
                            <div class="timeline-marker {{ $validation->statut === 'approuvee' ? 'bg-success' : ($validation->statut === 'rejetee' ? 'bg-danger' : 'bg-warning') }}">
                                <i class="fas fa-{{ $validation->statut === 'approuvee' ? 'check' : ($validation->statut === 'rejetee' ? 'times' : 'clock') }}"></i>
                            </div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Étape {{ $validation->etape }} - {{ $validation->validateur->nom_complet }}</h6>
                                <p class="mb-1">
                                    <span class="badge bg-{{ $validation->statut === 'approuvee' ? 'success' : ($validation->statut === 'rejetee' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($validation->statut) }}
                                    </span>
                                </p>
                                @if($validation->commentaire)
                                <p class="text-muted">{{ $validation->commentaire }}</p>
                                @endif
                                @if($validation->date_validation)
                                <small class="text-muted">{{ $validation->date_validation->format('d/m/Y H:i') }}</small>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-3">
                        <i class="fas fa-hourglass-start fa-2x text-muted mb-2"></i>
                        <p class="text-muted">Aucune validation initiée</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Informations du demandeur -->
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-user me-2"></i>Demandeur</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        @if($demande->fonctionnaire->photo)
                        <img src="{{ Storage::url($demande->fonctionnaire->photo) }}"
                             class="rounded-circle mb-2" width="80" height="80">
                        @else
                        <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center mb-2"
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-user fa-2x text-white"></i>
                        </div>
                        @endif
                        <h6>{{ $demande->fonctionnaire->nom_complet }}</h6>
                        <small class="text-muted">{{ $demande->fonctionnaire->poste }}</small>
                    </div>
                    <div class="mb-2">
                        <strong>Matricule:</strong> {{ $demande->fonctionnaire->matricule }}
                    </div>
                    <div class="mb-2">
                        <strong>Direction:</strong> {{ $demande->fonctionnaire->direction }}
                    </div>
                    <div class="mb-2">
                        <strong>Email:</strong> {{ $demande->fonctionnaire->email }}
                    </div>
                    <div class="mb-2">
                        <strong>Téléphone:</strong> {{ $demande->fonctionnaire->telephone ?? 'Non renseigné' }}
                    </div>
                </div>
            </div>

            <!-- Actions rapides -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5><i class="fas fa-bolt me-2"></i>Actions rapides</h5>
                </div>
                <div class="card-body">
                    @if($demande->statut === 'validee')
                    <div class="d-grid gap-2">
                        <a href="{{ route('demandes.generer-document', [$demande, 'note_verbale']) }}"
                           class="btn btn-outline-primary">
                            <i class="fas fa-file-pdf me-2"></i>
                            Note verbale
                        </a>
                        <a href="{{ route('demandes.generer-document', [$demande, 'lettre_immigration']) }}"
                           class="btn btn-outline-info">
                            <i class="fas fa-file-alt me-2"></i>
                            Lettre immigration
                        </a>
                        <a href="{{ route('demandes.generer-document', [$demande, 'recepisse']) }}"
                           class="btn btn-outline-success">
                            <i class="fas fa-receipt me-2"></i>
                            Récépissé
                        </a>
                    </div>
                    @else
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Les documents officiels seront disponibles une fois la demande validée.
                    </div>
                    @endif
                </div>
            </div>

            <!-- Historique -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5><i class="fas fa-history me-2"></i>Historique</h5>
                </div>
                <div class="card-body">
                    <div class="timeline-sm">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary">
                                <i class="fas fa-plus"></i>
                            </div>
                            <div class="timeline-content">
                                <small>Demande créée</small><br>
                                <small class="text-muted">{{ $demande->created_at->format('d/m/Y H:i') }}</small>
                            </div>
                        </div>
                        @if($demande->date_soumission)
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success">
                                <i class="fas fa-paper-plane"></i>
                            </div>
                            <div class="timeline-content">
                                <small>Demande soumise</small><br>
                                <small class="text-muted">{{ $demande->date_soumission->format('d/m/Y H:i') }}</small>
                            </div>
                        </div>
                        @endif
                        @if($demande->date_traitement)
                        <div class="timeline-item">
                            <div class="timeline-marker bg-info">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="timeline-content">
                                <small>Demande traitée</small><br>
                                <small class="text-muted">{{ $demande->date_traitement->format('d/m/Y H:i') }}</small>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        .timeline {
            position: relative;
            padding-left: 30px;
        }
        .timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #dee2e6;
        }
        .timeline-item {
            position: relative;
            padding-bottom: 20px;
        }
        .timeline-marker {
            position: absolute;
            left: -22px;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 12px;
        }
        .timeline-sm .timeline-marker {
            width: 20px;
            height: 20px;
            left: -17px;
        }
        .timeline-sm::before {
            left: 10px;
        }
        .timeline-sm {
            padding-left: 20px;
        }
    </style>
    @endpush

    @push('scripts')
    <script>
        function supprimerDocument(documentId) {
            if (confirm('ÃŠtes-vous sÃ»r de vouloir supprimer ce document ?')) {
                fetch(`/documents-joints/${documentId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Erreur lors de la suppression du document');
                    }
                });
            }
        }
    </script>
    @endpush
</x-app-layout>
