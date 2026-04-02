<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classe extends Model
{
    use HasFactory;

    protected $table = 'classe';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = ['nom_classe', 'nom_filiere'];

    public function modules()
    {
        return $this->belongsToMany(Module::class, 'module_classe', 'nom_classe', 'id_module');
    }


    public function groupes()
    {
        return $this->hasMany(Groupe::class, 'nom_classe', 'nom_classe');
    }





}