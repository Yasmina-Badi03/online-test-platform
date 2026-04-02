<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Test extends Model
{
    use HasFactory;

    protected $table = 'test';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = ['nom_test', 'niveau', 'date_lancement', 'date_expiration', 'id_module', 'nom_groupe'];

    public function questions()
    {
        return $this->belongsToMany(Question::class, 'question_test', 'id_test', 'id_question');
    }

    public function historique()
    {
        return $this->hasMany(Historique::class, 'id_test', 'id');
    }

    public function groupe()
{
    return $this->belongsTo(Groupe::class, 'nom_groupe', 'nom_groupe');
}
}