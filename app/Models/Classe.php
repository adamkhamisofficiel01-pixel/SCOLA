<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classe extends Model
{
    protected $table = 'classes';
    protected $fillable = ['nom', 'niveau'];

    public function etudiants()
    {
        return $this->hasMany(User::class, 'classe_id')->where('role', 'etudiant');
    }

    public function enseignements()
    {
        return $this->hasMany(Enseignement::class);
    }
}
