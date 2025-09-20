<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $guard = 'admin'; // سنستخدمه في ملف auth

    protected $fillable = ['nom', 'prenom', 'matricule', 'password'];

    protected $hidden = ['password'];
}

