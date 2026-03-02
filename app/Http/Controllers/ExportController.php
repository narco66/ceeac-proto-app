<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fonctionnaire;
use App\Models\AyantDroit;
use App\Models\Demande;
use App\Models\Validation;
use App\Exports\FonctionnairesExport;
use App\Exports\AyantsDroitExport;
use App\Exports\DemandesExport;
use App\Exports\ValidationsExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    /**
     * Exporter les fonctionnaires
     */
    public function fonctionnaires(Request $request)
    {
        $query = Fonctionnaire::with('user');

        // Appliquer les filtres
        if ($request->filled('direction')) {
            $query->where('direction', $request->direction);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhere('matricule', 'like', "%{$search}%");
            });
        }

        $fonctionnaires = $query->get();

        $format = $request->get('format', 'xlsx');

        if ($format === 'pdf') {
            return $this->exportFonctionnairesPDF($fonctionnaires);
        }

        return Excel::download(
            new FonctionnairesExport($fonctionnaires),
            'fonctionnaires_' . date('Y_m_d_H_i_s') . '.xlsx'
        );
    }

    /**
     * Exporter les ayants droit
     */
    public function ayantsDroit(Request $request)
    {
        $query = AyantDroit::with('fonctionnaire');

        // Appliquer les filtres
        if ($request->filled('fonctionnaire_id')) {
            $query->where('fonctionnaire_id', $request->fonctionnaire_id);
        }

        if ($request->filled('lien_parente')) {
            $query->where('lien_parente', $request->lien_parente);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $ayantsDroit = $query->get();

        $format = $request->get('format', 'xlsx');

        if ($format === 'pdf') {
            return $this->exportAyantsDroitPDF($ayantsDroit);
        }

        return Excel::download(
            new AyantsDroitExport($ayantsDroit),
            'ayants_droit_' . date('Y_m_d_H_i_s') . '.xlsx'
        );
    }

    /**
     * Exporter les demandes
     */
    public function demandes(Request $request)
    {
        $query = Demande::with(['fonctionnaire', 'ayantsDroit']);

        // Appliquer les filtres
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

        $demandes = $query->get();

        $format = $request->get('format', 'xlsx');

        if ($format === 'pdf') {
            return $this->exportDemandesPDF($demandes);
        }

        return Excel::download(
            new DemandesExport($demandes),
            'demandes_' . date('Y_m_d_H_i_s') . '.xlsx'
        );
    }

    /**
     * Exporter les validations
     */
    public function validations(Request $request)
    {
        $query = Validation::with(['demande.fonctionnaire', 'validateur']);

        // Appliquer les filtres
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('valideur_id')) {
            $query->where('valideur_id', $request->valideur_id);
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('created_at', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('created_at', '<=', $request->date_fin);
        }

        $validations = $query->get();

        $format = $request->get('format', 'xlsx');

        if ($format === 'pdf') {
            return $this->exportValidationsPDF($validations);
        }

        return Excel::download(
            new ValidationsExport($validations),
            'validations_' . date('Y_m_d_H_i_s') . '.xlsx'
        );
    }

    /**
     * Exporter les fonctionnaires en PDF
     */
    private function exportFonctionnairesPDF($fonctionnaires)
    {
        $pdf = Pdf::loadView('exports.fonctionnaires_pdf', compact('fonctionnaires'));
        return $pdf->download('fonctionnaires_' . date('Y_m_d_H_i_s') . '.pdf');
    }

    /**
     * Exporter les ayants droit en PDF
     */
    private function exportAyantsDroitPDF($ayantsDroit)
    {
        $pdf = Pdf::loadView('exports.ayants_droit_pdf', compact('ayantsDroit'));
        return $pdf->download('ayants_droit_' . date('Y_m_d_H_i_s') . '.pdf');
    }

    /**
     * Exporter les demandes en PDF
     */
    private function exportDemandesPDF($demandes)
    {
        $pdf = Pdf::loadView('exports.demandes_pdf', compact('demandes'));
        return $pdf->download('demandes_' . date('Y_m_d_H_i_s') . '.pdf');
    }

    /**
     * Exporter les validations en PDF
     */
    private function exportValidationsPDF($validations)
    {
        $pdf = Pdf::loadView('exports.validations_pdf', compact('validations'));
        return $pdf->download('validations_' . date('Y_m_d_H_i_s') . '.pdf');
    }
}
