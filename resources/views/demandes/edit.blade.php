<x-app-layout>
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>
                    <i class="fas fa-edit me-2"></i>
                    Modifier la demande {{ $demande->numero_demande }}
                </h1>
                <a href="{{ route('demandes.show', $demande) }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>
                    Retour
                </a>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('demandes.update', $demande) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-info-circle me-2"></i>Informations générales</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="type_demande" class="form-label">Type de demande *</label>
                                    <select class="form-select @error('type_demande') is-invalid @enderror"
                                            id="type_demande" name="type_demande" required>
                                        <option value="">Sélectionnez un type</option>
                                        <option value="visa" {{ old('type_demande', $demande->type_demande) == 'visa' ? 'selected' : '' }}>Visa</option>
                                        <option value="carte_diplomatique" {{ old('type_demande', $demande->type_demande) == 'carte_diplomatique' ? 'selected' : '' }}>Carte Diplomatique</option>
                                        <option value="autorisation" {{ old('type_demande', $demande->type_demande) == 'autorisation' ? 'selected' : '' }}>Autorisation</option>
                                        <option value="franchise" {{ old('type_demande', $demande->type_demande) == 'franchise' ? 'selected' : '' }}>Franchise</option>
                                        <option value="immatriculation" {{ old('type_demande', $demande->type_demande) == 'immatriculation' ? 'selected' : '' }}>Immatriculation</option>
                                    </select>
                                    @error('type_demande')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="sous_type_demande" class="form-label">Sous-type</label>
                                    <select class="form-select @error('sous_type_demande') is-invalid @enderror"
                                            id="sous_type_demande" name="sous_type_demande">
                                        <option value="">Sélectionnez un sous-type</option>
                                        @if($demande->sous_type_demande)
                                        <option value="{{ $demande->sous_type_demande }}" selected>
                                            {{ ucfirst(str_replace('_', ' ', $demande->sous_type_demande)) }}
                                        </option>
                                        @endif
                                    </select>
                                    @error('sous_type_demande')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="objet" class="form-label">Objet *</label>
                            <input type="text" class="form-control @error('objet') is-invalid @enderror"
                                   id="objet" name="objet" value="{{ old('objet', $demande->objet) }}" required>
                            @error('objet')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      id="description" name="description" rows="4">{{ old('description', $demande->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="priorite" class="form-label">Priorité *</label>
                                    <select class="form-select @error('priorite') is-invalid @enderror"
                                            id="priorite" name="priorite" required>
                                        <option value="basse" {{ old('priorite', $demande->priorite) == 'basse' ? 'selected' : '' }}>Basse</option>
                                        <option value="normale" {{ old('priorite', $demande->priorite) == 'normale' ? 'selected' : '' }}>Normale</option>
                                        <option value="haute" {{ old('priorite', $demande->priorite) == 'haute' ? 'selected' : '' }}>Haute</option>
                                        <option value="urgente" {{ old('priorite', $demande->priorite) == 'urgente' ? 'selected' : '' }}>Urgente</option>
                                    </select>
                                    @error('priorite')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="date_limite" class="form-label">Date limite</label>
                                    <input type="date" class="form-control @error('date_limite') is-invalid @enderror"
                                           id="date_limite" name="date_limite"
                                           value="{{ old('date_limite', $demande->date_limite?->format('Y-m-d')) }}"
                                           min="{{ date('Y-m-d') }}">
                                    @error('date_limite')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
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
                        <!-- Fonctionnaire -->
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="concerne_fonctionnaire"
                                   name="concerne_fonctionnaire" value="1"
                                   {{ old('concerne_fonctionnaire', $demande->concerne_fonctionnaire) ? 'checked' : '' }}>
                            <label class="form-check-label" for="concerne_fonctionnaire">
                                <strong>{{ $demande->fonctionnaire->nom_complet }}</strong> (Moi-même)
                            </label>
                        </div>

                        <!-- Ayants droit -->
                        @if($ayantsDroit->count() > 0)
                        <h6 class="text-primary mb-3">Ayants droit</h6>
                        @foreach($ayantsDroit as $ayant)
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="ayant_{{ $ayant->id }}"
                                   name="ayants_droit[]" value="{{ $ayant->id }}"
                                   {{ in_array($ayant->id, old('ayants_droit', $demande->ayantsDroit->pluck('id')->toArray())) ? 'checked' : '' }}>
                            <label class="form-check-label" for="ayant_{{ $ayant->id }}">
                                {{ $ayant->nom_complet }} ({{ ucfirst($ayant->lien_parente) }})
                            </label>
                        </div>
                        @endforeach
                        @endif
                    </div>
                </div>

                <!-- Documents existants -->
                @if($demande->documentsJoints->count() > 0)
                <div class="card mt-4">
                    <div class="card-header">
                        <h5><i class="fas fa-paperclip me-2"></i>Documents existants</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Type</th>
                                        <th>Nom du fichier</th>
                                        <th>Taille</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($demande->documentsJoints as $document)
                                    <tr id="document-{{ $document->id }}">
                                        <td>{{ $document->type_document }}</td>
                                        <td>{{ $document->nom_original }}</td>
                                        <td>{{ $document->taille_formattee }}</td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                    onclick="supprimerDocument({{ $document->id }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Nouveaux documents -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5><i class="fas fa-plus me-2"></i>Ajouter des documents</h5>
                    </div>
                    <div class="card-body">
                        <div id="documents-container">
                            <div class="document-item mb-3">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label">Type de document</label>
                                        <input type="text" class="form-control" name="types_documents[]"
                                               placeholder="Ex: Passeport, Carte d'identité...">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Fichier</label>
                                        <input type="file" class="form-control" name="documents[]"
                                               accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.gif">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm" id="add-document">
                            <i class="fas fa-plus me-1"></i>
                            Ajouter un document
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-info-circle me-2"></i>Informations</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <strong>Numéro de demande:</strong><br>
                            {{ $demande->numero_demande }}
                        </div>
                        <div class="mb-3">
                            <strong>Statut actuel:</strong><br>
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
                        <div class="mb-3">
                            <strong>Date de création:</strong><br>
                            {{ $demande->created_at->format('d/m/Y H:i') }}
                        </div>
                        @if($demande->date_soumission)
                        <div class="mb-3">
                            <strong>Date de soumission:</strong><br>
                            {{ $demande->date_soumission->format('d/m/Y H:i') }}
                        </div>
                        @endif
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-header">
                        <h5><i class="fas fa-exclamation-triangle me-2"></i>Attention</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-warning">
                            <small>
                                <i class="fas fa-info-circle me-1"></i>
                                Une fois soumise, cette demande ne pourra plus être modifiée.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('demandes.show', $demande) }}" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>
                        Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>
                        Sauvegarder
                    </button>
                </div>
            </div>
        </div>
    </form>

    @push('scripts')
    <script>
        $(document).ready(function() {
            // Gestion des sous-types selon le type de demande
            $('#type_demande').change(function() {
                const typeDemande = $(this).val();
                const sousTypeSelect = $('#sous_type_demande');

                if (typeDemande) {
                    $.get('{{ route("api.demandes.sous-types") }}', {type_demande: typeDemande})
                        .done(function(data) {
                            sousTypeSelect.html('<option value="">Sélectionnez un sous-type</option>');
                            $.each(data, function(key, value) {
                                sousTypeSelect.append('<option value="' + key + '">' + value + '</option>');
                            });
                        });
                } else {
                    sousTypeSelect.html('<option value="">Sélectionnez d\'abord un type</option>');
                }
            });

            // Charger les sous-types au chargement de la page
            if ($('#type_demande').val()) {
                $('#type_demande').trigger('change');
            }

            // Ajouter un document
            $('#add-document').click(function() {
                const documentItem = $('.document-item:first').clone();
                documentItem.find('input').val('');
                documentItem.append('<div class="col-md-12 mt-2"><button type="button" class="btn btn-outline-danger btn-sm remove-document"><i class="fas fa-trash"></i> Supprimer</button></div>');
                $('#documents-container').append(documentItem);
            });

            // Supprimer un document
            $(document).on('click', '.remove-document', function() {
                $(this).closest('.document-item').remove();
            });
        });

        function supprimerDocument(documentId) {
            if (confirm('Êtes-vous sûr de vouloir supprimer ce document ?')) {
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
                        $('#document-' + documentId).remove();
                    } else {
                        alert('Erreur lors de la suppression du document');
                    }
                });
            }
        }
    </script>
    @endpush
</x-app-layout>
