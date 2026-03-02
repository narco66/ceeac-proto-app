<?php

namespace App\Http\Controllers;

use App\Models\Demande;
use App\Models\Fonctionnaire;
use App\Models\AyantDroit;
use App\Models\DocumentJoint;
use App\Http\Requests\DemandeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Services\WorkflowService;
use App\Services\DocumentService;
use App\Services\NotificationService;

class DemandeController extends Controller
{
    protected $workflowService;
    protected $documentService;
    protected $notificationService;

    public function __construct(
        WorkflowService $workflowService,
        DocumentService $documentService,
        NotificationService $notificationService
    ) {
        $this->workflowService = $workflowService;
        $this->documentService = $documentService;
        $this->notificationService = $notificationService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Demande::with(['fonctionnaire', 'ayantsDroit']);

        // Filtrer par fonctionnaire si pas admin
        $user = Auth::user();
        if (!$user->hasAnyRole(['admin', 'chef_service', 'agent_protocole', 'directeur_protocole', 'secretaire_general'])) {
            $fonctionnaire = $user->fonctionnaire;
            if ($fonctionnaire) {
                $query->where('fonctionnaire_id', $fonctionnaire->id);
            }
        }

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('numero_demande', 'like', "%{$search}%")
                  ->orWhere('objet', 'like', "%{$search}%")
                  ->orWhereHas('fonctionnaire', function ($sq) use ($search) {
                      $sq->where('nom', 'like', "%{$search}%")
                        ->orWhere('prenom', 'like', "%{$search}%");
                  });
            });
        }

        // Filtres
        if ($request->filled('type_demande')) {
            $query->where('type_demande', $request->type_demande);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('priorite')) {
            $query->where('priorite', $request->priorite);
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('date_soumission', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('date_soumission', '<=', $request->date_fin);
        }

        // Tri — whitelist pour prévenir l'injection SQL via paramètre sort_by
        $allowedSorts = ['created_at', 'date_soumission', 'statut', 'priorite', 'type_demande', 'numero_demande'];
        $sortBy = in_array($request->get('sort_by'), $allowedSorts) ? $request->get('sort_by') : 'created_at';
        $sortDirection = $request->get('sort_direction') === 'asc' ? 'asc' : 'desc';
        $query->orderBy($sortBy, $sortDirection);

        $demandes = $query->paginate(15);

        // Données pour les filtres
        $typesDemande = [
            'visa' => 'Visa',
            'carte_diplomatique' => 'Carte Diplomatique',
            'autorisation' => 'Autorisation',
            'franchise' => 'Franchise',
            'immatriculation' => 'Immatriculation'
        ];

        $statuts = [
            Demande::STATUT_BROUILLON => 'Brouillon',
            Demande::STATUT_SOUMISE => 'Soumise',
            Demande::STATUT_EN_COURS => 'En cours',
            Demande::STATUT_VALIDEE => 'Validée',
            Demande::STATUT_REJETEE => 'Rejetée',
            Demande::STATUT_TERMINEE => 'Terminée'
        ];

        $priorites = [
            'basse' => 'Basse',
            'normale' => 'Normale',
            'haute' => 'Haute',
            'urgente' => 'Urgente'
        ];

        return view('demandes.index', compact(
            'demandes',
            'typesDemande',
            'statuts',
            'priorites'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        $fonctionnaire = $user->fonctionnaire;

        if (!$fonctionnaire) {
            return redirect()->route('dashboard')
                ->with('error', 'Vous devez être enregistré comme fonctionnaire pour créer une demande.');
        }

        $ayantsDroit = $fonctionnaire->ayantsDroit()->actifs()->get();

        return view('demandes.create', compact('fonctionnaire', 'ayantsDroit'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DemandeRequest $request)
    {
        try {
            $user = Auth::user();
            $fonctionnaire = $user->fonctionnaire;

            if (!$fonctionnaire) {
                return redirect()->route('dashboard')
                    ->with('error', 'Vous devez être enregistré comme fonctionnaire pour créer une demande.');
            }

            $demandeData = $request->except(['ayants_droit', 'documents', 'details_vehicule']);
            $demandeData['fonctionnaire_id'] = $fonctionnaire->id;

            // Gérer les détails spécifiques selon le type
            if ($request->type_demande === 'immatriculation' && $request->has('details_vehicule')) {
                $demandeData['description'] = json_encode($request->details_vehicule);
            }

            $demande = Demande::create($demandeData);

            // Associer les ayants droit
            if ($request->has('ayants_droit')) {
                $demande->ayantsDroit()->attach($request->ayants_droit);
            }

            // Gérer les documents
            if ($request->hasFile('documents')) {
                foreach ($request->file('documents') as $index => $document) {
                    $this->storeDocument($demande, $document, $request->get('types_documents')[$index] ?? 'document');
                }
            }

            // Envoyer une notification de création au demandeur
            $this->notificationService->notifierCreationDemande($demande);

            // Si l'utilisateur souhaite soumettre directement (checkbox "soumettre")
            if ($request->boolean('soumettre_maintenant')) {
                $this->workflowService->initierWorkflow($demande);
                $this->workflowService->soumettreDemande($demande);
            }

            return redirect()->route('demandes.show', $demande)
                ->with('success', 'Demande créée avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la création de la demande: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Demande $demande)
    {
        $this->authorize('view', $demande);

        $demande->load([
            'fonctionnaire.user',
            'ayantsDroit',
            'validations.validateur',
            'documentsJoints'
        ]);

        return view('demandes.show', compact('demande'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Demande $demande)
    {
        $this->authorize('update', $demande);

        if (!$demande->peutEtreModifiee()) {
            return redirect()->route('demandes.show', $demande)
                ->with('error', 'Cette demande ne peut plus être modifiée.');
        }

        $ayantsDroit = $demande->fonctionnaire->ayantsDroit()->actifs()->get();
        $demande->load(['ayantsDroit', 'documentsJoints']);

        return view('demandes.edit', compact('demande', 'ayantsDroit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DemandeRequest $request, Demande $demande)
    {
        $this->authorize('update', $demande);

        if (!$demande->peutEtreModifiee()) {
            return redirect()->route('demandes.show', $demande)
                ->with('error', 'Cette demande ne peut plus être modifiée.');
        }

        try {
            $demandeData = $request->except(['ayants_droit', 'documents', 'details_vehicule']);

            // Gérer les détails spécifiques selon le type
            if ($request->type_demande === 'immatriculation' && $request->has('details_vehicule')) {
                $demandeData['description'] = json_encode($request->details_vehicule);
            }

            $demande->update($demandeData);

            // Mettre à jour les ayants droit
            if ($request->has('ayants_droit')) {
                $demande->ayantsDroit()->sync($request->ayants_droit);
            } else {
                $demande->ayantsDroit()->detach();
            }

            // Gérer les nouveaux documents
            if ($request->hasFile('documents')) {
                foreach ($request->file('documents') as $index => $document) {
                    $this->storeDocument($demande, $document, $request->get('types_documents')[$index] ?? 'document');
                }
            }

            return redirect()->route('demandes.show', $demande)
                ->with('success', 'Demande mise à jour avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la mise à jour de la demande: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Demande $demande)
    {
        $this->authorize('delete', $demande);

        if (!$demande->peutEtreSupprimee()) {
            return redirect()->route('demandes.index')
                ->with('error', 'Cette demande ne peut pas être supprimée.');
        }

        try {
            // Supprimer les documents associés
            foreach ($demande->documentsJoints as $document) {
                $document->supprimerFichier();
            }

            $demande->delete();

            return redirect()->route('demandes.index')
                ->with('success', 'Demande supprimée avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression de la demande: ' . $e->getMessage());
        }
    }

    /**
     * Soumettre une demande
     */
    public function soumettre(Demande $demande)
    {
        $this->authorize('update', $demande);

        if ($demande->statut !== Demande::STATUT_BROUILLON) {
            return redirect()->route('demandes.show', $demande)
                ->with('error', 'Cette demande ne peut pas être soumise.');
        }

        try {
            // Initialiser le workflow si pas encore fait (demande en brouillon pur)
            if ($demande->validations()->count() === 0) {
                $this->workflowService->initierWorkflow($demande);
            }
            $this->workflowService->soumettreDemande($demande);

            return redirect()->route('demandes.show', $demande)
                ->with('success', 'Demande soumise avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la soumission de la demande: ' . $e->getMessage());
        }
    }

    /**
     * Annuler une demande
     */
    public function annuler(Demande $demande)
    {
        $this->authorize('update', $demande);

        if (!in_array($demande->statut, [Demande::STATUT_BROUILLON, Demande::STATUT_SOUMISE])) {
            return redirect()->route('demandes.show', $demande)
                ->with('error', 'Cette demande ne peut pas être annulée.');
        }

        try {
            // Le statut 'annulee' est distinct du brouillon — la demande ne peut pas être ressuscitée
            $demande->update(['statut' => Demande::STATUT_ANNULEE]);

            return redirect()->route('demandes.index')
                ->with('success', 'Demande annulée avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'annulation de la demande: ' . $e->getMessage());
        }
    }

    /**
     * Télécharger un document
     */
    public function telechargerDocument(DocumentJoint $document)
    {
        $this->authorize('view', $document->demande);

        if (!$document->fichierExiste()) {
            return redirect()->back()
                ->with('error', 'Le fichier demandé n\'existe pas.');
        }

        $disk = Storage::disk('public')->exists($document->chemin)
            ? Storage::disk('public')
            : Storage::disk('local');

        return $disk->download($document->chemin, $document->nom_original);
    }

    /**
     * Supprimer un document
     */
    public function supprimerDocument(DocumentJoint $document)
    {
        $this->authorize('update', $document->demande);

        if (!$document->demande->peutEtreModifiee()) {
            return redirect()->back()
                ->with('error', 'Les documents de cette demande ne peuvent plus être modifiés.');
        }

        try {
            $document->delete();

            return redirect()->back()
                ->with('success', 'Document supprimé avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression du document: ' . $e->getMessage());
        }
    }

    /**
     * Générer un document officiel
     */
    public function genererDocument(Demande $demande, $typeDocument)
    {
        $this->authorize('view', $demande);

        try {
            $document = $this->documentService->genererDocument($demande, $typeDocument);
            $path = $document['chemin_absolu'] ?? Storage::disk('local')->path($document['chemin']);

            return response()->download($path, $document['nom']);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la génération du document: ' . $e->getMessage());
        }
    }

    /**
     * Stocker un document
     */
    private function storeDocument(Demande $demande, $file, $typeDocument)
    {
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        // Stockage sur disque privé (hors répertoire public) — conformité CdC §VI-1.4
        $path = $file->storeAs('demandes/' . $demande->id, $filename, 'local');

        DocumentJoint::create([
            'demande_id' => $demande->id,
            'nom_fichier' => $filename,
            'nom_original' => $file->getClientOriginalName(),
            'chemin' => $path,
            'type_document' => $typeDocument,
            'taille' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'date_upload' => now(),
            'hash_fichier' => hash_file('sha256', $file->getRealPath()),
        ]);
    }

    /**
     * Obtenir les sous-types selon le type de demande (API)
     */
    public function getSousTypes(Request $request)
    {
        $typeDemande = $request->get('type_demande');
        $sousTypes = [];

        switch ($typeDemande) {
            case 'visa':
                $sousTypes = [
                    'visa_diplomatique' => 'Visa Diplomatique',
                    'visa_courtoisie' => 'Visa de Courtoisie'
                ];
                break;
            case 'autorisation':
                $sousTypes = [
                    'autorisation_entree' => 'Autorisation d\'Entrée',
                    'autorisation_sortie' => 'Autorisation de Sortie'
                ];
                break;
        }

        return response()->json($sousTypes);
    }
}
