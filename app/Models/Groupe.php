<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Groupe extends Model
{
    use HasFactory;

    protected $table = 'groupe'; // Nom de la table
    protected $primaryKey = 'id'; // Clé primaire
    public $timestamps = false; // Pas de colonnes created_at et updated_at

    protected $fillable = ['nom_groupe', 'nom_classe']; // Colonnes modifiables

    /**
     * Relation avec le modèle Classe
     */
    public function classe()
    {
        return $this->belongsTo(Classe::class, 'nom_classe', 'nom_classe');
    }

    /**
     * Relation avec le modèle Etudiant
     */
    public function etudiants()
    {
        return $this->hasMany(Etudiant::class, 'nom_groupe', 'nom_groupe');
    }

    public function tests()
    {
        return $this->hasMany(Test::class, 'nom_groupe', 'nom_groupe');
    }
}