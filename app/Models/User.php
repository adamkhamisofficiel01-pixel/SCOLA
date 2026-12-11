<?php

namespace App\Models;

use App\Notifications\ResetPasswordFr;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    public const ROLES = [
        'admin' => 'Administrateur',
        'professeur' => 'Professeur',
        'etudiant' => 'Étudiant',
    ];

    protected $fillable = [
        'nom', 'prenom', 'username', 'email', 'password',
        'role', 'actif', 'matricule', 'classe_id',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'actif' => 'boolean',
        ];
    }

    public function getNomCompletAttribute(): string
    {
        return trim($this->prenom.' '.mb_strtoupper($this->nom));
    }

    public function getRoleLabelAttribute(): string
    {
        return self::ROLES[$this->role] ?? $this->role;
    }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isProfesseur(): bool { return $this->role === 'professeur'; }
    public function isEtudiant(): bool { return $this->role === 'etudiant'; }

    public function classe()
    {
        return $this->belongsTo(Classe::class, 'classe_id');
    }

    /** Notes reçues (étudiant) */
    public function notes()
    {
        return $this->hasMany(Note::class, 'etudiant_id');
    }

    /** Affectations (professeur) */
    public function enseignements()
    {
        return $this->hasMany(Enseignement::class, 'professeur_id');
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordFr($token));
    }
}
