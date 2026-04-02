<?php

namespace App\Exports;

use App\Models\Enseignant;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class EnseignantsExport implements FromCollection, WithHeadings
{
    /**
     * Retourne les données à exporter.
     */
    public function collection()
    {
        return Enseignant::join('users', 'enseignants.id', '=', 'users.id')
            ->select('enseignants.id', 'users.Nom', 'users.Prenom', 'users.email', 'users.telephone', 'enseignants.departement')
            ->get();
    }

    /**
     * Définit les en-têtes du fichier exporté.
     */
    public function headings(): array
    {
        return [
            'ID',
            'Nom',
            'Prénom',
            'Email',
            'Téléphone',
            'Département',
        ];
    }
}