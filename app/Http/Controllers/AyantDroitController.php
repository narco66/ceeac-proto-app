<?php

namespace App\Http\Controllers;

use App\Models\AyantDroit;
use App\Models\Fonctionnaire;
use App\Http\Requests\AyantDroitRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AyantDroitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    /**
     * Détermine si l'utilisateur peut voir tous les fonctionnaires
     * (tout rôle ayant des responsabilités de gestion).
     */
    private function isManager(): bool
    {
        return Auth::user()->hasAnyRole([
            'admin',
            'secretaire_general',
            'directeur_protocole',
            'chef_service',
            'agent_protocole',
        ]);
    }

    public function index(Request $request)
    {
        $query = AyantDroit::with('fonctionnaire');
        $user = Auth::user();
        $userFonctionnaire = $user->fonctionnaire;
        $isManager = $this->isManager();

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhereHas('fonctionnaire', function ($sq) use ($search) {
                      $sq->where('nom', 'like', "%{$search}%")
                        ->orWhere('prenom', 'like', "%{$search}%");
                  });
            });
        }

        // Filtres / visibilité : un fonctionnaire ne voit que ses ayants droit
        if ($userFonctionnaire && !$isManager) {
            $query->where('fonctionnaire_id', $userFonctionnaire->id);
        } elseif ($request->filled('fonctionnaire_id')) {
            $query->where('fonctionnaire_id', $request->fonctionnaire_id);
        }

        if ($request->filled('lien_parente')) {
            $query->where('lien_parente', $request->lien_parente);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Tri
        $sortBy = $request->get('sort_by', 'nom');
        $sortDirection = $request->get('sort_direction', 'asc');
        $query->orderBy($sortBy, $sortDirection);

        $ayantsDroit = $query->paginate(15);

        // Données pour les filtres
        $fonctionnaires = $isManager
            ? Fonctionnaire::actifs()->orderBy('nom')->get()
            : collect($userFonctionnaire ? [$userFonctionnaire] : []);
        $liensParente = ['conjoint', 'enfant', 'parent', 'frere', 'soeur', 'autre'];

        return view('ayants-droit.index', compact('ayantsDroit', 'fonctionnaires', 'liensParente'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $user = Auth::user();
        $userFonctionnaire = $user->fonctionnaire;
        $isManager = $this->isManager();

        $fonctionnaires = $isManager
            ? Fonctionnaire::actifs()->orderBy('nom')->get()
            : collect($userFonctionnaire ? [$userFonctionnaire] : []);

        $fonctionnaireId = $request->get('fonctionnaire_id', $userFonctionnaire->id ?? null);

        return view('ayants-droit.create', compact('fonctionnaires', 'fonctionnaireId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AyantDroitRequest $request)
    {
        try {
            $user = Auth::user();
            $userFonctionnaire = $user->fonctionnaire;
            $isManager = $this->isManager();

            $fonctionnaireId = $request->get('fonctionnaire_id', $userFonctionnaire->id ?? null);

            // Un fonctionnaire ne peut créer que pour lui-même
            if (!$isManager && $userFonctionnaire && $fonctionnaireId !== $userFonctionnaire->id) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Vous ne pouvez créer des ayants droit que pour vous-même.');
            }

            if (!$fonctionnaireId) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Aucun fonctionnaire associé pour créer un ayant droit.');
            }

            $ayantDroitData = $request->except('photo');
            $ayantDroitData['fonctionnaire_id'] = $fonctionnaireId;

            // Gestion de la photo
            if ($request->hasFile('photo')) {
                $photo = $request->file('photo');
                $filename = Str::uuid() . '.' . $photo->getClientOriginalExtension();
                $path = $photo->storeAs('ayants-droit/photos', $filename, 'public');
                $ayantDroitData['photo'] = $path;
            }

            $ayantDroit = AyantDroit::create($ayantDroitData);

            return redirect()->route('ayants-droit.index')
                ->with('success', 'Ayant droit créé avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la création de l\'ayant droit: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(AyantDroit $ayantDroit)
    {
        $ayantDroit->load('fonctionnaire');

        // Demandes impliquant cet ayant droit
        $demandes = $ayantDroit->demandes()
            ->with(['fonctionnaire'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('ayants-droit.show', compact('ayantDroit', 'demandes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AyantDroit $ayantDroit)
    {
        $user = Auth::user();
        $userFonctionnaire = $user->fonctionnaire;
        $isManager = $this->isManager();

        // Un fonctionnaire ne peut éditer que ses ayants droit
        if (!$isManager && $userFonctionnaire && $ayantDroit->fonctionnaire_id !== $userFonctionnaire->id) {
            abort(403, 'Accès non autorisé');
        }

        $fonctionnaires = $isManager
            ? Fonctionnaire::actifs()->orderBy('nom')->get()
            : collect($userFonctionnaire ? [$userFonctionnaire] : []);
        return view('ayants-droit.edit', compact('ayantDroit', 'fonctionnaires'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AyantDroitRequest $request, AyantDroit $ayantDroit)
    {
        try {
            $ayantDroitData = $request->except('photo');

            // Gestion de la photo
            if ($request->hasFile('photo')) {
                // Supprimer l'ancienne photo
                if ($ayantDroit->photo) {
                    Storage::disk('public')->delete($ayantDroit->photo);
                }

                $photo = $request->file('photo');
                $filename = Str::uuid() . '.' . $photo->getClientOriginalExtension();
                $path = $photo->storeAs('ayants-droit/photos', $filename, 'public');
                $ayantDroitData['photo'] = $path;
            }

            $ayantDroit->update($ayantDroitData);

            return redirect()->route('ayants-droit.index')
                ->with('success', 'Ayant droit mis à jour avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la mise à jour de l\'ayant droit: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AyantDroit $ayantDroit)
    {
        try {
            // Vérifier s'il y a des demandes liées
            if ($ayantDroit->demandes()->exists()) {
                return redirect()->back()
                    ->with('error', 'Impossible de supprimer cet ayant droit car il est lié à des demandes.');
            }

            // Supprimer la photo
            if ($ayantDroit->photo) {
                Storage::disk('public')->delete($ayantDroit->photo);
            }

            // Supprimer l'ayant droit (soft delete)
            $ayantDroit->delete();

            return redirect()->route('ayants-droit.index')
                ->with('success', 'Ayant droit supprimé avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression de l\'ayant droit: ' . $e->getMessage());
        }
    }

    /**
     * Activer/Désactiver un ayant droit
     */
    public function toggleStatus(AyantDroit $ayantDroit)
    {
        try {
            $newStatus = $ayantDroit->statut === 'actif' ? 'inactif' : 'actif';
            $ayantDroit->update(['statut' => $newStatus]);

            return redirect()->back()
                ->with('success', 'Statut de l\'ayant droit mis à jour avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour du statut: ' . $e->getMessage());
        }
    }

    /**
     * Obtenir les ayants droit d'un fonctionnaire (API)
     */
    public function getByFonctionnaire(Request $request)
    {
        $fonctionnaireId = $request->get('fonctionnaire_id');

        if (!$fonctionnaireId) {
            return response()->json([]);
        }

        $ayantsDroit = AyantDroit::where('fonctionnaire_id', $fonctionnaireId)
            ->where('statut', 'actif')
            ->get();

        return response()->json($ayantsDroit);
    }
}
