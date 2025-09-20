<?php

// app/Models/Cellule.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cellule extends Model
{
    protected $fillable = ['nom', 'capacite'];

    public function prisonniers()
    {
        return $this->hasMany(Prisonnier::class);
    }
}

