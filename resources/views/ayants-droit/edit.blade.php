<x-app-layout>
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h1><i class="fas fa-user-edit me-2"></i>Modifier l'ayant droit</h1>
            <a href="{{ route('ayants-droit.show', $ayantDroit) }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('ayants-droit.update', $ayantDroit) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-id-card me-2"></i>Informations</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nom *</label>
                                    <input type="text" name="nom" class="form-control" value="{{ old('nom', $ayantDroit->nom) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Prénom *</label>
                                    <input type="text" name="prenom" class="form-control" value="{{ old('prenom', $ayantDroit->prenom) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Lien de parenté *</label>
                                    <select name="lien_parente" class="form-select" required>
                                        <option value="">Sélectionnez</option>
                                        @foreach(['conjoint','enfant','parent','frere','soeur','autre'] as $lien)
                                            <option value="{{ $lien }}" @selected(old('lien_parente', $ayantDroit->lien_parente) === $lien)>{{ ucfirst($lien) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Date de naissance *</label>
                                    <input type="date" name="date_naissance" class="form-control" value="{{ old('date_naissance', optional($ayantDroit->date_naissance)->format('Y-m-d')) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Sexe *</label>
                                    <select name="sexe" class="form-select" required>
                                        <option value="">Sélectionnez</option>
                                        <option value="masculin" @selected(old('sexe', $ayantDroit->sexe)==='masculin')>Masculin</option>
                                        <option value="feminin" @selected(old('sexe', $ayantDroit->sexe)==='feminin')>Féminin</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Statut *</label>
                                    <select name="statut" class="form-select" required>
                                        <option value="actif" @selected(old('statut', $ayantDroit->statut)==='actif')>Actif</option>
                                        <option value="inactif" @selected(old('statut', $ayantDroit->statut)==='inactif')>Inactif</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Photo</label>
                            <input type="file" name="photo" class="form-control" accept="image/*">
                            @if($ayantDroit->photo)
                                <small class="text-muted d-block mt-1">Photo actuelle : <a href="{{ Storage::url($ayantDroit->photo) }}" target="_blank">voir</a></small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-user-tie me-2"></i>Fonctionnaire associé</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Fonctionnaire *</label>
                            <select name="fonctionnaire_id" class="form-select" required>
                                @foreach(($fonctionnaires ?? []) as $fonctionnaire)
                                    <option value="{{ $fonctionnaire->id }}" @selected(old('fonctionnaire_id', $ayantDroit->fonctionnaire_id) == $fonctionnaire->id)>
                                        {{ $fonctionnaire->nom_complet ?? ($fonctionnaire->nom ?? '') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('ayants-droit.show', $ayantDroit) }}" class="btn btn-outline-secondary">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</x-app-layout>
