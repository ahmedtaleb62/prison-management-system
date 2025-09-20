<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rapport extends Model
{
    use HasFactory;
    protected $fillable = [
    'prisonnier_id',
    'medecin_id',
    'rapport',
    'date_rapport',
    'fichier',
];

 public function prisonnier()
    {
        return $this->belongsTo(Prisonnier::class);
    }

    public function medecin()
    {
        return $this->belongsTo(User::class, 'medecin_id');
    }
}
