<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Prisonnier extends Model
{
    use HasFactory;

    protected $fillable = [

    'nom',
    'prenom',
    'matricule', // si utilisé
    'sex',
    'date_naissance',
    'date_arrestation',
    'crime',
    'cellule_id',
    'officier_id',
    'medecin_id',
    'avocat_id',
    'etat',
    'date_fin_peine',
    'description', // si tu l'utilises
];




    // === Relations ===

    public function cellule()
    {
        return $this->belongsTo(Cellule::class);
    }

    public function officier()
    {
        return $this->belongsTo(User::class, 'officier_id');
    }

    public function medecin()
    {
        return $this->belongsTo(User::class, 'medecin_id');
    }

    public function avocat()
    {
        return $this->belongsTo(User::class, 'avocat_id');
    }

    public function visites()
    {
        return $this->hasMany(Visite::class);
    }

    public function rapports()
    {
        return $this->hasMany(Rapport::class);
    }

    // === Accessoire : libération automatique (optionnel) ===
    public function isLibereAutomatiquement()
    {
        return $this->etat === 'condamné'
            && $this->date_fin_peine
            && Carbon::parse($this->date_fin_peine)->isPast();
    }
}
