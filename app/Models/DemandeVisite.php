<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DemandeVisite extends Model
{
    use HasFactory;

    protected $fillable = [
        'prisonnier_id',
        'demandeur_id',
        'role_demandeur',
        'statut',
        'date_souhaitee',
        'date_validee',
    ];

    public function prisonnier()
    {
        return $this->belongsTo(Prisonnier::class);
    }

    public function demandeur()
    {
        return $this->belongsTo(User::class, 'demandeur_id');
    }
}

