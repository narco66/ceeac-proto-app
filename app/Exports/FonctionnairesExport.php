<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FonctionnairesExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    protected $fonctionnaires;

    public function __construct($fonctionnaires)
    {
        $this->fonctionnaires = $fonctionnaires;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return $this->fonctionnaires->map(function ($fonctionnaire) {
            return [
                'matricule' => $fonctionnaire->matricule,
                'nom_complet' => $fonctionnaire->nom_complet,
                'email' => $fonctionnaire->email,
                'telephone' => $fonctionnaire->telephone,
                'poste' => $fonctionnaire->poste,
                'direction' => $fonctionnaire->direction,
                'statut' => ucfirst($fonctionnaire->statut),
                'date_creation' => $fonctionnaire->created_at->format('d/m/Y'),
            ];
        });
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Matricule',
            'Nom complet',
            'Email',
            'Téléphone',
            'Poste',
            'Direction',
            'Statut',
            'Date de création',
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
