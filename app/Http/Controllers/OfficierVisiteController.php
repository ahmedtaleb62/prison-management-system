<?php

namespace App\Http\Controllers;

use App\Models\Visite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OfficierVisiteController extends Controller
{
     public function index()
    {
        $officierId = Auth::id();

        // Récupère les visites dont le prisonnier appartient à cet officier
        $visites = Visite::whereHas('prisonnier', function ($query) use ($officierId) {
            $query->where('officier_id', $officierId);
        })->with('prisonnier')->get();

        return view('Officier.visites.index', compact('visites'));
    }
}
