<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nom',
        'prenom',
        'role',
        'matricule',
        'phone',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Mutateur pour hacher automatiquement le mot de passe.
     */
    public function setPasswordAttribute($password)
    {
        $this->attributes['password'] = bcrypt($password);
    }

    /**
     * Relation : l'utilisateur en tant qu'officier
     */
    public function prisonniersCommeOfficier()
    {
        return $this->hasMany(Prisonnier::class, 'officier_id');
    }

    /**
     * Relation : l'utilisateur en tant que médecin
     */
    public function prisonniersCommeMedecin()
    {
        return $this->hasMany(Prisonnier::class, 'medecin_id');
    }

    /**
     * Relation : l'utilisateur en tant qu'avocat
     */
    public function prisonniersCommeAvocat()
    {
        return $this->hasMany(Prisonnier::class, 'avocat_id');
    }

    /**
     * Vérifie si l'utilisateur est un officier.
     */
    public function estOfficier()
    {
        return $this->role === 'officer';
    }

    /**
     * Vérifie si l'utilisateur est un médecin.
     */
    public function estMedecin()
    {
        return $this->role === 'medecin';
    }

    /**
     * Vérifie si l'utilisateur est un avocat.
     */
    public function estAvocat()
    {
        return $this->role === 'doctor';
    }
}
