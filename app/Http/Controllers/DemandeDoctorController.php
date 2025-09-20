<?php

namespace App\Http\Controllers;

use App\Models\DemandeVisite;
use App\Models\Prisonnier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DemandeDoctorController extends Controller
{
    // Afficher la liste des demandes du demandeur connecté (doctor ou avocat)
    public function index()
    {
        $demandes = DemandeVisite::where('demandeur_id', Auth::id())->get();
        return view('Doctor.demande.index', compact('demandes'));
    }

    // Afficher le formulaire de création
    public function create()
    {
        $prisonniers = Prisonnier::where(function($q) {
            $role = Auth::user()->role;
            if ($role === 'doctor') {
                $q->where('medecin_id', Auth::id());
            } elseif ($role === 'lawyer') {
                $q->where('avocat_id', Auth::id());
            }
        })->get();

        return view('Doctor.demande.create', compact('prisonniers'));
    }

    // Enregistrer la demande de visite
    public function store(Request $request)
    {
        $request->validate([
            'prisonnier_id' => 'required|exists:prisonniers,id',
            'date_souhaitee' => 'required|date|after_or_equal:today',
          
        ]);

        DemandeVisite::create([
            'prisonnier_id' => $request->prisonnier_id,
            'demandeur_id' => Auth::id(),
            'role_demandeur' => Auth::user()->role,
            'date_souhaitee' => $request->date_souhaitee,
        ]);

        return redirect()->route('doctor.demande.index')->with('success', 'Demande envoyée.');
    }

    // Afficher le formulaire d'édition pour l'admin
    public function edit($id)
    {
        $demande = DemandeVisite::findOrFail($id);
        return view('Doctor.demande.edit', compact('demande'));
    }

    // Mettre à jour le statut de la demande (admin)
    public function update(Request $request, $id)
    {
        $request->validate([
            'date_souhaitee' => 'nullable|date|after_or_equal:today'
        ]);

        $demande = DemandeVisite::findOrFail($id);
        $demande->update([
            'date_souhaitee' => $request->statut === 'acceptee' ? $request->date_validee : null
        ]);

        return redirect()->route('doctor.demande.index')->with('success', 'Statut mis à jour.');
    }
}
