<?php

namespace App\Http\Controllers;

use App\Models\Prisonnier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedecinPrisonnierController extends Controller
{
    /**
     * Affiche les prisonniers liés au médecin connecté.
     */
    public function index()
    {
        $medecinId = Auth::id();

        $prisonniers = Prisonnier::where('medecin_id', $medecinId)->get();

        return view('Doctor.patients.index', compact('prisonniers'));
    }

    /**
     * Affiche les détails d’un prisonnier spécifique.
     */
    public function show($id)
    {
        $medecinId = Auth::id();

        $prisonnier = Prisonnier::where('id', $id)
            ->where('medecin_id', $medecinId)
            ->firstOrFail();

        return view('Doctor.patients.show', compact('prisonnier'));
    }

    // Les autres méthodes sont inutilisées ici, mais on les laisse vides pour respecter le -r

    public function create() { }

    public function store(Request $request) { }

    public function edit($id) { }

    public function update(Request $request, $id) { }

    public function destroy($id) {
        
     }
}
