<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enseignant extends Model
{
    use HasFactory;

    protected $table = 'enseignants';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = ['id', 'departement'];

    public function modules()
    {
        return $this->belongsToMany(Module::class, 'module_enseignant', 'id_enseignant', 'id_module');
    }
}