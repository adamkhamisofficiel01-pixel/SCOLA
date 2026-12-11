<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enseignement extends Model
{
    protected $fillable = ['professeur_id', 'classe_id', 'module_id'];

    public function professeur()
    {
        return $this->belongsTo(User::class, 'professeur_id');
    }

    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }

    public function module()
    {
        return $this->belongsTo(Module::class);
    }
}
