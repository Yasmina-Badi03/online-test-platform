<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Historique extends Model
{
    use HasFactory;

    protected $table = 'historique';
    public $timestamps = false;

    protected $fillable = ['id_etudiant', 'id_test', 'validation', 'score', 'date_test'];

    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class, 'id_etudiant', 'id');
    }

    public function test()
    {
        return $this->belongsTo(Test::class, 'id_test', 'id');
    }
}