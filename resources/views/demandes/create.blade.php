<x-app-layout>
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="fas fa-plus me-2"></i>Nouvelle demande</h1>
                <a href="{{ route('demandes.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>
                    Retour
                </a>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('demandes.store') }}" enctype="multipart/form-data">
        @csrf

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
                                        <option value="visa" {{ old('type_demande') == 'visa' ? 'selected' : '' }}>Visa</option>
                                        <option value="carte_diplomatique" {{ old('type_demande') == 'carte_diplomatique' ? 'selected' : '' }}>Carte Diplomatique</option>
                                        <option value="autorisation" {{ old('type_demande') == 'autorisation' ? 'selected' : '' }}>Autorisation</option>
                                        <option value="franchise" {{ old('type_demande') == 'franchise' ? 'selected' : '' }}>Franchise</option>
                                        <option value="immatriculation" {{ old('type_demande') == 'immatriculation' ? 'selected' : '' }}>Immatriculation</option>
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
                                        <option value="">Sélectionnez d'abord un type</option>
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
                                   id="objet" name="objet" value="{{ old('objet') }}" required>
                            @error('objet')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      id="description" name="description" rows="4">{{ old('description') }}</textarea>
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
                                        <option value="normale" {{ old('priorite') == 'normale' ? 'selected' : '' }}>Normale</option>
                                        <option value="basse" {{ old('priorite') == 'basse' ? 'selected' : '' }}>Basse</option>
                                        <option value="haute" {{ old('priorite') == 'haute' ? 'selected' : '' }}>Haute</option>
                                        <option value="urgente" {{ old('priorite') == 'urgente' ? 'selected' : '' }}>Urgente</option>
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
                                           id="date_limite" name="date_limite" value="{{ old('date_limite') }}" min="{{ date('Y-m-d') }}">
                                    @error('date_limite')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Champs spécifiques pour l'immatriculation -->
                        <div id="details_vehicule" style="display: none;">
                            <h6 class="text-primary mb-3">Détails du véhicule</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="marque" class="form-label">Marque *</label>
                                        <input type="text" class="form-control" id="marque" name="details_vehicule[marque]"
                                               value="{{ old('details_vehicule.marque') }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="modele" class="form-label">Modèle *</label>
                                        <input type="text" class="form-control" id="modele" name="details_vehicule[modele]"
                                               value="{{ old('details_vehicule.modele') }}">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="annee" class="form-label">Année *</label>
                                        <input type="number" class="form-control" id="annee" name="details_vehicule[annee]"
                                               value="{{ old('details_vehicule.annee') }}" min="1900" max="{{ date('Y') + 1 }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="couleur" class="form-label">Couleur *</label>
                                        <input type="text" class="form-control" id="couleur" name="details_vehicule[couleur]"
                                               value="{{ old('details_vehicule.couleur') }}">
                                    </div>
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
                                   name="concerne_fonctionnaire" value="1" {{ old('concerne_fonctionnaire') ? 'checked' : '' }}>
                            <label class="form-check-label" for="concerne_fonctionnaire">
                                <strong>{{ $fonctionnaire->nom_complet }}</strong> (Moi-même)
                            </label>
                        </div>

                        <!-- Ayants droit -->
                        @if($ayantsDroit->count() > 0)
                        <h6 class="text-primary mb-3">Ayants droit</h6>
                        @foreach($ayantsDroit as $ayant)
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="ayant_{{ $ayant->id }}"
                                   name="ayants_droit[]" value="{{ $ayant->id }}"
                                   {{ in_array($ayant->id, old('ayants_droit', [])) ? 'checked' : '' }}>
                            <label class="form-check-label" for="ayant_{{ $ayant->id }}">
                                {{ $ayant->nom_complet }} ({{ ucfirst($ayant->lien_parente) }})
                            </label>
                        </div>
                        @endforeach
                        @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Vous n'avez pas d'ayants droit enregistrés.
                            <a href="{{ route('ayants-droit.create', ['fonctionnaire_id' => $fonctionnaire->id]) }}"
                               class="alert-link">Ajouter un ayant droit</a>.
                        </div>
                        @endif

                        @error('beneficiaires')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Documents -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5><i class="fas fa-paperclip me-2"></i>Documents justificatifs</h5>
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
                            <strong>Demandeur:</strong><br>
                            {{ $fonctionnaire->nom_complet }}<br>
                            <small class="text-muted">{{ $fonctionnaire->poste }}</small><br>
                            <small class="text-muted">{{ $fonctionnaire->direction }}</small>
                        </div>
                        <div class="mb-3">
                            <strong>Matricule:</strong><br>
                            {{ $fonctionnaire->matricule }}
                        </div>
                        <div class="mb-3">
                            <strong>Email:</strong><br>
                            {{ $fonctionnaire->email }}
                        </div>
                        <div class="mb-3">
                            <strong>Téléphone:</strong><br>
                            {{ $fonctionnaire->telephone ?? 'Non renseigné' }}
                        </div>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-header">
                        <h5><i class="fas fa-exclamation-triangle me-2"></i>Important</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-warning">
                            <small>
                                <i class="fas fa-info-circle me-1"></i>
                                Assurez-vous que tous les documents sont lisibles et en format accepté
                                (PDF, DOC, DOCX, JPG, PNG, GIF).
                            </small>
                        </div>
                        <div class="alert alert-info">
                            <small>
                                <i class="fas fa-save me-1"></i>
                                Par défaut, la demande est enregistrée comme <strong>brouillon</strong>.
                                Utilisez « Créer et soumettre » pour la lancer immédiatement dans le circuit de validation.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Champ caché pour contrôler la soumission immédiate -->
        <input type="hidden" name="soumettre_maintenant" id="soumettre_maintenant" value="0">

        <div class="row mt-4">
            <div class="col-12">
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('demandes.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>
                        Annuler
                    </a>
                    <button type="submit" class="btn btn-outline-primary" id="btn-brouillon">
                        <i class="fas fa-save me-2"></i>
                        Enregistrer (brouillon)
                    </button>
                    <button type="submit" class="btn btn-primary" id="btn-soumettre">
                        <i class="fas fa-paper-plane me-2"></i>
                        Créer et soumettre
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

                sousTypeSelect.html('<option value="">Chargement...</option>');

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

                // Afficher/masquer les détails du véhicule
                if (typeDemande === 'immatriculation') {
                    $('#details_vehicule').show();
                } else {
                    $('#details_vehicule').hide();
                }
            });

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

            // Activer la soumission immédiate via le bouton dédié
            $('#btn-soumettre').click(function() {
                $('#soumettre_maintenant').val('1');
            });
            $('#btn-brouillon').click(function() {
                $('#soumettre_maintenant').val('0');
            });

            // Valider qu'au moins un bénéficiaire est sélectionné
            $('form').submit(function() {
                const beneficiaires = $('input[name="concerne_fonctionnaire"]:checked, input[name="ayants_droit[]"]:checked');
                if (beneficiaires.length === 0) {
                    alert('Vous devez sélectionner au moins un bénéficiaire (vous-même ou un ayant droit).');
                    return false;
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
