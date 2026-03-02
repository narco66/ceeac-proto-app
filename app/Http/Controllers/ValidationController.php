<?php

namespace App\Http\Controllers;

use App\Models\Validation;
use App\Models\Demande;
use App\Http\Requests\ValidationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\WorkflowService;
use App\Services\NotificationService;

class ValidationController extends Controller
{
    protected $workflowService;
    protected $notificationService;

    public function __construct(
        WorkflowService $workflowService,
        NotificationService $notificationService
    ) {
        $this->workflowService = $workflowService;
        $this->notificationService = $notificationService;
    }

    /**
     * Display a listing of validations to process.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $fonctionnaire = $user->fonctionnaire;
        $isAdmin = $user->hasRole('admin');

        if (!$fonctionnaire && !$isAdmin) {
            return redirect()->route('dashboard')
                ->with('error', 'Vous devez être enregistré comme fonctionnaire pour accéder aux validations.');
        }

        // Débloquer les validations restées "en_cours" sans décision pour ce validateur (ou globalement pour un admin)
        $this->workflowService->debloquerValidationsBloquees($isAdmin ? null : $fonctionnaire->id);

        $query = Validation::with(['demande.fonctionnaire', 'demande.ayantsDroit']);

        // Ne pas afficher les validations dont la demande est déjà finalisée (sauf pour un admin/SG qui peut forcer)
        if (!$isAdmin) {
            $query->whereHas('demande', function ($q) {
                $q->whereNotIn('statut', [Demande::STATUT_VALIDEE, Demande::STATUT_TERMINEE]);
            });
        }

        // Restreindre aux validations du fonctionnaire sauf pour les admins qui voient tout
        if (!$isAdmin) {
            $query->where('valideur_id', $fonctionnaire->id);
        }

        // Filtres
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('type_demande')) {
            $query->whereHas('demande', function ($q) use ($request) {
                $q->where('type_demande', $request->type_demande);
            });
        }

        // Tri
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDirection = $request->get('sort_direction', 'desc');
        $query->orderBy($sortBy, $sortDirection);

        $validations = $query->paginate(15);

        // Statistiques (globales pour admin, ciblées sinon)
        $statsQuery = Validation::query();
        if (!$isAdmin) {
            $statsQuery->where('valideur_id', $fonctionnaire->id);
        }

        $stats = [
            'en_attente' => (clone $statsQuery)->where('statut', Validation::STATUT_EN_ATTENTE)->count(),
            'en_cours' => (clone $statsQuery)->where('statut', Validation::STATUT_EN_COURS)->count(),
            'approuvees' => (clone $statsQuery)->where('statut', Validation::STATUT_APPROUVEE)->count(),
            'rejetees' => (clone $statsQuery)->where('statut', Validation::STATUT_REJETEE)->count(),
        ];

        return view('validations.index', compact('validations', 'stats'));
    }

    /**
     * Show the form for processing a validation.
     */
    public function show(Validation $validation)
    {
        $this->authorize('view', $validation);

        $isAdmin = Auth::user()->hasRole('admin');

        // Ne pas afficher une validation si la demande est déjà finalisée (sauf pour un admin/SG)
        if (!$isAdmin && in_array($validation->demande->statut, [Demande::STATUT_VALIDEE, Demande::STATUT_TERMINEE])) {
            return redirect()->route('validations.index')
                ->with('info', 'Cette demande est déjà validée et n\'apparaît plus dans les validations.');
        }

        // Débloquer une éventuelle validation bloquée avant affichage
        if ($validation->statut === Validation::STATUT_EN_COURS && !$validation->decision) {
            $this->workflowService->debloquerValidationsBloquees($validation->valideur_id);
            $validation->refresh();
        }

        $validation->load([
            'demande.fonctionnaire',
            'demande.ayantsDroit',
            'demande.documentsJoints',
            'demande.validations.validateur'
        ]);

        return view('validations.show', compact('validation'));
    }

    /**
     * Process a validation.
     */
    public function process(ValidationRequest $request, Validation $validation)
    {
        $this->authorize('process', $validation);

        $user = Auth::user();
        $isAdmin = $user->hasRole('admin');

        if (!$isAdmin && !$validation->peutEtreTraitee()) {
            return redirect()->route('validations.show', $validation)
                ->with('error', 'Cette validation ne peut plus être traitée.');
        }

        try {
            // Validation en urgence : l'admin/SG peut approuver et finaliser directement
            if ($isAdmin && $request->decision === Validation::DECISION_APPROUVER) {
                $validateur = $validation->validateur ?: ($user->fonctionnaire ?? null);
                $this->workflowService->validerEnUrgence($validation->demande, $validateur, $request->validated());
            } else {
                $this->workflowService->traiterValidation($validation, $request->validated());
            }

            return redirect()->route('validations.index')
                ->with('success', 'Validation traitée avec succès.');
        } catch (\Exception $e) {
            // Si l'erreur survient avant enregistrement d'une décision, on remet la validation en attente
            try {
                $validation->refresh();
                if ($validation->statut === Validation::STATUT_EN_COURS && !$validation->decision) {
                    $validation->update(['statut' => Validation::STATUT_EN_ATTENTE]);
                }
            } catch (\Throwable $inner) {
                // On ignore pour ne pas masquer l'erreur principale
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors du traitement de la validation: ' . $e->getMessage());
        }
    }

    /**
     * Prendre en charge une validation
     */
    public function prendre(Validation $validation)
    {
        $this->authorize('process', $validation);

        if ($validation->statut !== Validation::STATUT_EN_ATTENTE) {
            return redirect()->route('validations.index')
                ->with('error', 'Cette validation ne peut plus être prise en charge.');
        }

        try {
            $validation->update(['statut' => Validation::STATUT_EN_COURS]);

            return redirect()->route('validations.show', $validation)
                ->with('success', 'Validation prise en charge avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la prise en charge: ' . $e->getMessage());
        }
    }

    /**
     * Historique des validations
     */
    public function historique(Request $request)
    {
        $user = Auth::user();
        $fonctionnaire = $user->fonctionnaire;

        if (!$fonctionnaire) {
            return redirect()->route('dashboard')
                ->with('error', 'Vous devez être enregistré comme fonctionnaire pour accéder à l\'historique.');
        }

        $query = Validation::with(['demande.fonctionnaire'])
            ->where('valideur_id', $fonctionnaire->id)
            ->whereIn('statut', [Validation::STATUT_APPROUVEE, Validation::STATUT_REJETEE]);

        // Filtres
        if ($request->filled('mois')) {
            $query->whereMonth('date_validation', $request->mois);
        }

        if ($request->filled('annee')) {
            $query->whereYear('date_validation', $request->annee);
        }

        $validations = $query->orderBy('date_validation', 'desc')->paginate(20);

        return view('validations.historique', compact('validations'));
    }
}
