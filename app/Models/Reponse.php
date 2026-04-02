<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reponse extends Model
{
    use HasFactory;

    protected $table = 'reponse';
    protected $primaryKey = 'id_reponse';
    public $timestamps = false;

    protected $fillable = ['id_reponse', 'id_etudiant', 'id_question', 'reponse_donnee', 'correcte', 'duree_reponse'];

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class, 'id_etudiant', 'id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class, 'id_question', 'id_question');
    }
}