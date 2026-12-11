<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $fillable = ['code', 'nom', 'coefficient'];

    public function notes()
    {
        return $this->hasMany(Note::class);
    }

    public function enseignements()
    {
        return $this->hasMany(Enseignement::class);
    }
}
