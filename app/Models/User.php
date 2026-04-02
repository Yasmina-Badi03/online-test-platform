<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'password',
    ];

    public $timestamps = false;

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    /**
     * Relations
     */
    public function etudiant()
    {
        return $this->hasOne(Etudiant::class, 'id', 'id');
    }

    public function enseignant()
    {
        return $this->hasOne(Enseignant::class, 'id', 'id');
    }

    public function admin()
    {
        return $this->hasOne(Admin::class, 'id', 'id');
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }


}