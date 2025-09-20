<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visite extends Model
{
    use HasFactory;

    protected $fillable = [
        'prisonnier_id',
        'nom_visiteur',
        'relation',
        'date_visite',
        'remarques',
    ];

    public function prisonnier()
    {
        return $this->belongsTo(Prisonnier::class);
    }
}
