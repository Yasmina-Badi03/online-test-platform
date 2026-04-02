<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $table = 'question';
    protected $primaryKey = 'id_question';
    public $timestamps = false;

    protected $fillable = ['id_question', 'ennonce', 'reponse_correcte', 'choix1', 'choix2', 'choix3', 'note', 'niveau', 'duree_max', 'id_module'];

    public function module()
    {
        return $this->belongsTo(Module::class, 'id_module', 'id_module');
    }

    public function tests()
    {
        return $this->belongsToMany(Test::class, 'question_test', 'id_question', 'id_test');
    }
}