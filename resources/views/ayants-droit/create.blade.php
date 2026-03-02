<x-app-layout>
    <div class="row mb-4">
        <div class="col-12">
            <h1><i class="fas fa-user-plus me-2"></i>Créer un ayant droit</h1>
        </div>
    </div>

    <form method="POST" action="{{ route('ayants-droit.store') }}" enctype="multipart/form-data">
        @csrf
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
                                    <input type="text" name="nom" class="form-control" value="{{ old('nom') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Prénom *</label>
                                    <input type="text" name="prenom" class="form-control" value="{{ old('prenom') }}" required>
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
                                            <option value="{{ $lien }}" @selected(old('lien_parente') === $lien)>{{ ucfirst($lien) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Date de naissance *</label>
                                    <input type="date" name="date_naissance" class="form-control" value="{{ old('date_naissance') }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Sexe *</label>
                                    <select name="sexe" class="form-select" required>
                                        <option value="">Sélectionnez</option>
                                        <option value="masculin" @selected(old('sexe')==='masculin')>Masculin</option>
                                        <option value="feminin" @selected(old('sexe')==='feminin')>Féminin</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Statut *</label>
                                    <select name="statut" class="form-select" required>
                                        <option value="actif" @selected(old('statut','actif')==='actif')>Actif</option>
                                        <option value="inactif" @selected(old('statut')==='inactif')>Inactif</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Photo</label>
                            <input type="file" name="photo" class="form-control" accept="image/*">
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
                                <option value="">Sélectionnez</option>
                                @foreach(($fonctionnaires ?? []) as $fonctionnaire)
                                    <option value="{{ $fonctionnaire->id }}" @selected(old('fonctionnaire_id', $fonctionnaireId ?? null) == $fonctionnaire->id)>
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
            <a href="{{ route('ayants-droit.index') }}" class="btn btn-outline-secondary">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</x-app-layout>
