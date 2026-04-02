<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    protected $table = 'module';
    protected $primaryKey = 'id_module';
    public $timestamps = false;

    protected $fillable = ['id_module', 'nom_module'];

    public function enseignants()
    {
        return $this->belongsToMany(Enseignant::class, 'module_enseignant', 'id_module', 'id_enseignant');
    }

    public function classes()
    {
        return $this->belongsToMany(Classe::class, 'module_classe', 'id_module', 'nom_classe');
    }

    public function questions()
    {
        return $this->hasMany(Question::class, 'id_module', 'id_module');
    }
}