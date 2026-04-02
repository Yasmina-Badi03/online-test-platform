<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    use HasFactory;

    protected $table = 'etudiant';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = ['id', 'nom_groupe'];

    public function groupe()
    {
        return $this->belongsTo(Groupe::class, 'nom_groupe', 'nom_groupe');
    }

    public function reponses()
    {
        return $this->hasMany(Reponse::class, 'id_etudiant', 'id');
    }

    public function historique()
    {
        return $this->hasMany(Historique::class, 'id_etudiant', 'id');
    }

    public function classe()
    {
        return $this->belongsTo(Classe::class, 'nom_classe', 'nom_classe');
    }  

}