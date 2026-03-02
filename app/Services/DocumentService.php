<?php

namespace App\Services;

use App\Models\Demande;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Barryvdh\DomPDF\Facade\Pdf;

class DocumentService
{
    /**
     * Générer un document officiel
     */
    public function genererDocument(Demande $demande, string $typeDocument): array
    {
        $methodName = 'generer' . ucfirst(str_replace('_', '', $typeDocument));

        if (!method_exists($this, $methodName)) {
            throw new \Exception("Type de document non supporté: {$typeDocument}");
        }

        return $this->$methodName($demande);
    }

    /**
     * Générer une note verbale
     */
    protected function genererNoteVerbale(Demande $demande): array
    {
        $data = [
            'demande' => $demande,
            'fonctionnaire' => $demande->fonctionnaire,
            'ayantsDroit' => $demande->ayantsDroit,
            'date' => now()->format('d/m/Y'),
            'numero' => $this->genererNumeroDocument('NV', $demande->id),
        ];

        $pdf = Pdf::loadView('documents.note_verbale', $data);
        $filename = "note_verbale_{$demande->numero_demande}.pdf";
        $path = "documents/notes_verbales/{$filename}";
        $disk = Storage::disk('local');

        $disk->put($path, $pdf->output());

        return [
            'nom' => $filename,
            'chemin' => $path,
            'chemin_absolu' => $disk->path($path),
            'type' => 'note_verbale',
        ];
    }

    /**
     * Générer une lettre d'immigration
     */
    protected function genererLettreImmigration(Demande $demande): array
    {
        $data = [
            'demande' => $demande,
            'fonctionnaire' => $demande->fonctionnaire,
            'ayantsDroit' => $demande->ayantsDroit,
            'date' => now()->format('d/m/Y'),
            'numero' => $this->genererNumeroDocument('LI', $demande->id),
        ];

        $pdf = Pdf::loadView('documents.lettre_immigration', $data);
        $filename = "lettre_immigration_{$demande->numero_demande}.pdf";
        $path = "documents/lettres_immigration/{$filename}";
        $disk = Storage::disk('local');

        $disk->put($path, $pdf->output());

        return [
            'nom' => $filename,
            'chemin' => $path,
            'chemin_absolu' => $disk->path($path),
            'type' => 'lettre_immigration',
        ];
    }

    /**
     * Générer un récépissé
     */
    protected function genererRecepisse(Demande $demande): array
    {
        $data = [
            'demande' => $demande,
            'fonctionnaire' => $demande->fonctionnaire,
            'ayantsDroit' => $demande->ayantsDroit,
            'date' => now()->format('d/m/Y'),
            'numero' => $this->genererNumeroDocument('REC', $demande->id),
        ];

        $pdf = Pdf::loadView('documents.recepisse', $data);
        $filename = "recepisse_{$demande->numero_demande}.pdf";
        $path = "documents/recepisse/{$filename}";
        $disk = Storage::disk('local');

        $disk->put($path, $pdf->output());

        return [
            'nom' => $filename,
            'chemin' => $path,
            'chemin_absolu' => $disk->path($path),
            'type' => 'recepisse',
        ];
    }

    /**
     * Générer un numéro de document
     */
    protected function genererNumeroDocument(string $prefix, int $demandeId): string
    {
        $year = date('Y');
        $number = str_pad($demandeId, 4, '0', STR_PAD_LEFT);
        return "{$prefix}-{$year}-{$number}";
    }

    /**
     * Obtenir le template d'un document
     */
    public function getTemplate(string $typeDocument): string
    {
        $templates = [
            'note_verbale' => 'documents.note_verbale',
            'lettre_immigration' => 'documents.lettre_immigration',
            'recepisse' => 'documents.recepisse',
        ];

        return $templates[$typeDocument] ?? throw new \Exception("Template non trouvé pour: {$typeDocument}");
    }

    /**
     * Vérifier si un document peut être généré
     */
    public function peutGenererDocument(Demande $demande, string $typeDocument): bool
    {
        // Seules les demandes validées peuvent générer des documents
        if ($demande->statut !== 'validee') {
            return false;
        }

        // Vérifications spécifiques selon le type de document
        switch ($typeDocument) {
            case 'note_verbale':
                return in_array($demande->type_demande, ['visa', 'carte_diplomatique', 'franchise']);
            case 'lettre_immigration':
                return in_array($demande->type_demande, ['autorisation', 'visa']);
            case 'recepisse':
                return true; // Tous les types peuvent avoir un récépissé
            default:
                return false;
        }
    }

    /**
     * Obtenir la liste des documents disponibles pour une demande
     */
    public function getDocumentsDisponibles(Demande $demande): array
    {
        $documents = [];

        if ($this->peutGenererDocument($demande, 'note_verbale')) {
            $documents[] = [
                'type' => 'note_verbale',
                'nom' => 'Note Verbale',
                'description' => 'Document officiel adressé au Ministère des Affaires Étrangères',
                'icone' => 'fas fa-file-pdf',
            ];
        }

        if ($this->peutGenererDocument($demande, 'lettre_immigration')) {
            $documents[] = [
                'type' => 'lettre_immigration',
                'nom' => 'Lettre d\'Immigration',
                'description' => 'Document adressé à la Direction de l\'Immigration',
                'icone' => 'fas fa-file-alt',
            ];
        }

        if ($this->peutGenererDocument($demande, 'recepisse')) {
            $documents[] = [
                'type' => 'recepisse',
                'nom' => 'Récépissé',
                'description' => 'Reçu de dépôt de la demande',
                'icone' => 'fas fa-receipt',
            ];
        }

        return $documents;
    }
}
