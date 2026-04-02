<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Filiere extends Model
{
    use HasFactory;

    protected $table = 'filiere'; // Nom de la table
    protected $primaryKey = 'id'; // Clé primaire
    public $timestamps = false; // Pas de colonnes created_at et updated_at

    protected $fillable = ['nom_filiere']; // Colonnes modifiables
}