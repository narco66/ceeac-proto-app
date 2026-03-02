<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DemandesExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    protected $demandes;

    public function __construct($demandes)
    {
        $this->demandes = $demandes;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return $this->demandes->map(function ($demande) {
            return [
                'numero_demande' => $demande->numero_demande,
                'fonctionnaire' => $demande->fonctionnaire->nom_complet,
                'type_demande' => ucfirst(str_replace('_', ' ', $demande->type_demande)),
                'sous_type_demande' => $demande->sous_type_demande ? ucfirst(str_replace('_', ' ', $demande->sous_type_demande)) : '',
                'objet' => $demande->objet,
                'statut' => ucfirst($demande->statut),
                'priorite' => ucfirst($demande->priorite),
                'date_soumission' => $demande->date_soumission ? $demande->date_soumission->format('d/m/Y H:i') : '',
                'date_traitement' => $demande->date_traitement ? $demande->date_traitement->format('d/m/Y H:i') : '',
                'ayants_droit' => $demande->ayantsDroit->pluck('nom_complet')->join(', '),
            ];
        });
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Numéro de demande',
            'Fonctionnaire',
            'Type de demande',
            'Sous-type',
            'Objet',
            'Statut',
            'Priorité',
            'Date de soumission',
            'Date de traitement',
            'Ayants droit',
        ];
    }

    /**
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
