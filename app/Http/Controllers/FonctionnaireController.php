<?php

namespace App\Http\Controllers;

use App\Models\Fonctionnaire;
use App\Models\User;
use App\Http\Requests\FonctionnaireRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FonctionnaireController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Fonctionnaire::with('user');

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhere('matricule', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filtres
        if ($request->filled('direction')) {
            $query->where('direction', $request->direction);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        // Tri
        $sortBy = $request->get('sort_by', 'id');
        $sortDirection = $request->get('sort_direction', 'desc');
        $query->orderBy($sortBy, $sortDirection);

        $fonctionnaires = $query->paginate(15);

        // Données pour les filtres
        $directions = Fonctionnaire::distinct()->pluck('direction')->sort();

        return view('fonctionnaires.index', compact('fonctionnaires', 'directions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('fonctionnaires.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FonctionnaireRequest $request)
    {
        try {
            DB::transaction(function () use ($request) {
                $userEmail = $request->input('user.email');
                $existingUser = User::where('email', $userEmail)->first();

                if ($existingUser) {
                    // Empêcher d'attacher un fonctionnaire à un utilisateur déjà lié
                    if ($existingUser->fonctionnaire) {
                        throw new \RuntimeException('Un fonctionnaire est déjà associé à cet utilisateur.');
                    }

                    // Mettre à jour les infos de l'utilisateur existant
                    $updateData = ['name' => $request->input('user.name')];
                    if ($request->filled('user.password')) {
                        $updateData['password'] = Hash::make($request->input('user.password'));
                    }
                    $existingUser->update($updateData);
                    $user = $existingUser;
                } else {
                    // Créer l'utilisateur
                    $user = User::create([
                        'name'     => $request->input('user.name'),
                        'email'    => $userEmail,
                        'password' => Hash::make($request->input('user.password')),
                    ]);
                }

                // Créer le fonctionnaire via la relation pour garantir user_id
                $fonctionnaireData = $request->except(['user', 'photo']);

                // Gestion de la photo
                if ($request->hasFile('photo')) {
                    $photo = $request->file('photo');
                    $filename = Str::uuid() . '.' . $photo->getClientOriginalExtension();
                    $path = $photo->storeAs('fonctionnaires/photos', $filename, 'public');
                    $fonctionnaireData['photo'] = $path;
                }

                $user->fonctionnaire()->create($fonctionnaireData);

                // Assigner le rôle de fonctionnaire
                if (!$user->hasRole('fonctionnaire')) {
                    $user->assignRole('fonctionnaire');
                }
            });

            return redirect()->route('fonctionnaires.index')
                ->with('success', 'Fonctionnaire créé avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la création du fonctionnaire : ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Fonctionnaire $fonctionnaire)
    {
        $fonctionnaire->load(['user', 'ayantsDroit', 'demandes.ayantsDroit']);

        // Statistiques du fonctionnaire
        $stats = [
            'total_demandes' => $fonctionnaire->demandes->count(),
            'demandes_en_cours' => $fonctionnaire->demandes->whereIn('statut', ['soumise', 'en_cours'])->count(),
            'demandes_validees' => $fonctionnaire->demandes->where('statut', 'validee')->count(),
            'demandes_rejetees' => $fonctionnaire->demandes->where('statut', 'rejetee')->count(),
            'total_ayants_droit' => $fonctionnaire->ayantsDroit->where('statut', 'actif')->count(),
        ];

        // Demandes récentes
        $demandesRecentes = $fonctionnaire->demandes()
            ->with(['ayantsDroit'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('fonctionnaires.show', compact('fonctionnaire', 'stats', 'demandesRecentes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Fonctionnaire $fonctionnaire)
    {
        $fonctionnaire->load('user');
        return view('fonctionnaires.edit', compact('fonctionnaire'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FonctionnaireRequest $request, Fonctionnaire $fonctionnaire)
    {
        try {
            // Mettre à jour l'utilisateur
            $userData = [
                'name' => $request->input('user.name'),
                'email' => $request->input('user.email'),
            ];

            if ($request->filled('user.password')) {
                $userData['password'] = Hash::make($request->input('user.password'));
            }

            $fonctionnaire->user->update($userData);

            // Mettre à jour le fonctionnaire
            $fonctionnaireData = $request->except(['user', 'photo']);

            // Gestion de la photo
            if ($request->hasFile('photo')) {
                // Supprimer l'ancienne photo
                if ($fonctionnaire->photo) {
                    Storage::disk('public')->delete($fonctionnaire->photo);
                }

                $photo = $request->file('photo');
                $filename = Str::uuid() . '.' . $photo->getClientOriginalExtension();
                $path = $photo->storeAs('fonctionnaires/photos', $filename, 'public');
                $fonctionnaireData['photo'] = $path;
            }

            $fonctionnaire->update($fonctionnaireData);

            return redirect()->route('fonctionnaires.index')
                ->with('success', 'Fonctionnaire mis à jour avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la mise à jour du fonctionnaire: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Fonctionnaire $fonctionnaire)
    {
        try {
            // Supprimer la photo
            if ($fonctionnaire->photo) {
                Storage::disk('public')->delete($fonctionnaire->photo);
            }

            // Supprimer le fonctionnaire (soft delete)
            $fonctionnaire->delete();

            return redirect()->route('fonctionnaires.index')
                ->with('success', 'Fonctionnaire supprimé avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression du fonctionnaire: ' . $e->getMessage());
        }
    }

    /**
     * Activer/Désactiver un fonctionnaire
     */
    public function toggleStatus(Fonctionnaire $fonctionnaire)
    {
        try {
            $newStatus = $fonctionnaire->statut === 'actif' ? 'inactif' : 'actif';
            $fonctionnaire->update(['statut' => $newStatus]);

            return redirect()->back()
                ->with('success', 'Statut du fonctionnaire mis à jour avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour du statut: ' . $e->getMessage());
        }
    }

    /**
     * Obtenir les ayants droit d'un fonctionnaire (API)
     */
    public function getAyantsDroit(Fonctionnaire $fonctionnaire)
    {
        $ayantsDroit = $fonctionnaire->ayantsDroit()
            ->where('statut', 'actif')
            ->get();

        return response()->json($ayantsDroit);
    }

    /**
     * Exporter la liste des fonctionnaires
     */
    public function export(Request $request)
    {
        // Cette méthode sera implémentée dans la section export
        return redirect()->back()
            ->with('info', 'Fonctionnalité d\'export à venir.');
    }
}
