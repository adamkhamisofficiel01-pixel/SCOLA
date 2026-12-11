<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $fillable = [
        'etudiant_id', 'module_id', 'professeur_id',
        'type_evaluation', 'valeur', 'coefficient', 'date_evaluation', 'commentaire',
    ];

    protected function casts(): array
    {
        return [
            'valeur' => 'float',
            'coefficient' => 'float',
            'date_evaluation' => 'date',
        ];
    }

    public function etudiant()
    {
        return $this->belongsTo(User::class, 'etudiant_id');
    }

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function professeur()
    {
        return $this->belongsTo(User::class, 'professeur_id');
    }
}
