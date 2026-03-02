<?php

namespace App\Http\Controllers;

use App\Models\DocumentJoint;
use App\Models\Demande;
use App\Http\Requests\DocumentJointRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentJointController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(DocumentJointRequest $request)
    {
        $demande = Demande::findOrFail($request->demande_id);
        $this->authorize('update', $demande);

        if (!$demande->peutEtreModifiee()) {
            return response()->json([
                'error' => 'Les documents de cette demande ne peuvent plus être modifiés.'
            ], 403);
        }

        try {
            $file = $request->file('fichier');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            // Stockage sur disque privé (hors répertoire public) — conformité CdC §VI-1.4
            $path = $file->storeAs('demandes/' . $demande->id, $filename, 'local');

            $document = DocumentJoint::create([
                'demande_id' => $demande->id,
                'nom_fichier' => $filename,
                'nom_original' => $file->getClientOriginalName(),
                'chemin' => $path,
                'type_document' => $request->type_document,
                'taille' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'date_upload' => now(),
                'hash_fichier' => hash_file('sha256', $file->getRealPath()),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Document ajouté avec succès.',
                'document' => $document
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erreur lors de l\'ajout du document: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(DocumentJoint $document)
    {
        $this->authorize('view', $document->demande);

        if (!$document->fichierExiste()) {
            return response()->json(['error' => 'Fichier non trouvé'], 404);
        }

        return Storage::disk('local')->response($document->chemin);
    }

    /**
     * Download the specified resource.
     */
    public function download(DocumentJoint $document)
    {
        $this->authorize('view', $document->demande);

        if (!$document->fichierExiste()) {
            return redirect()->back()
                ->with('error', 'Le fichier demandé n\'existe pas.');
        }

        return Storage::disk('local')->download($document->chemin, $document->nom_original);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DocumentJoint $document)
    {
        $this->authorize('update', $document->demande);

        if (!$document->demande->peutEtreModifiee()) {
            return response()->json([
                'error' => 'Les documents de cette demande ne peuvent plus être modifiés.'
            ], 403);
        }

        try {
            $document->delete();

            return response()->json([
                'success' => true,
                'message' => 'Document supprimé avec succès.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erreur lors de la suppression du document: ' . $e->getMessage()
            ], 500);
        }
    }
}
