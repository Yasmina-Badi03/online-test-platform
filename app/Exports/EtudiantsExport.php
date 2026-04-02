<?php

namespace App\Exports;

use App\Models\Etudiant;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class EtudiantsExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Etudiant::join('users', 'etudiant.id', '=', 'users.id')
                       ->join('groupe','groupe.nom_groupe','=','etudiant.nom_groupe')
                       ->join('classe','classe.nom_classe','=','groupe.nom_classe')
                       ->join('filiere','filiere.nom_filiere','=','classe.nom_filiere')
            ->select('etudiant.id', 'users.Nom', 'users.Prenom', 'users.email', 'users.telephone', 'filiere.nom_filiere','classe.nom_classe','etudiant.nom_groupe')
            ->get();
}
public function headings(): array
{
    return [
        'ID',
        'Nom',
        'Prénom',
        'Email',
        'Téléphone',
        'Filière',
        'Classe',
        'Groupe',
        
    ];
}
}
