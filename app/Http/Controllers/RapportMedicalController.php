<?php

namespace App\Http\Controllers;

use App\Models\Rapport;
use App\Models\Prisonnier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RapportMedicalController extends Controller
{
    /**
     * Afficher la liste des rapports médicaux.
     */
    public function index()
    {
        $rapports = Rapport::with('prisonnier', 'medecin')->latest()->get();
        return view('Doctor.rapport.index', compact('rapports'));
    }

    /**
     * Afficher le formulaire de création d'un rapport.
     */
   

public function create()
{
    $medecinId = Auth::id(); // ID du médecin connecté

    $prisonniers = Prisonnier::where('medecin_id', $medecinId)->get();

    return view('Doctor.rapport.create', compact('prisonniers'));
}


    /**
     * Enregistrer un nouveau rapport médical.
     */
    public function store(Request $request)
    {
        $request->validate([
            'prisonnier_id' => 'required|exists:prisonniers,id',
            'rapport' => 'required|string',
            'date_rapport' => 'required|date',
            'fichier' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048',
        ]);

        $fichierPath = null;
        if ($request->hasFile('fichier')) {
            $fichierPath = $request->file('fichier')->store('rapports', 'public');
        }

        Rapport::create([
            'prisonnier_id' => $request->prisonnier_id,
            'medecin_id' => Auth::id(),
            'rapport' => $request->rapport,
            'date_rapport' => $request->date_rapport,
            'fichier' => $fichierPath,
        ]);

        return redirect()->route('doctor.rapports.index')->with('success', 'Rapport médical enregistré avec succès.');
    }

    /**
     * Afficher un rapport médical.
     */
    public function show(Rapport $rapport)
    {
        return view('Doctor.rapport.show', compact('rapport'));
    }

    /**
     * Afficher le formulaire d'édition.
     */
    public function edit(Rapport $rapport)
    {
        $prisonniers = Prisonnier::all();
        return view('Doctor.rapport.edit', compact('rapport', 'prisonniers'));
    }

    /**
     * Mettre à jour le rapport.
     */
    public function update(Request $request, Rapport $rapport)
    {
        $request->validate([
            'prisonnier_id' => 'required|exists:prisonniers,id',
            'rapport' => 'required|string',
            'date_rapport' => 'required|date',
            'fichier' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048',
        ]);

        if ($request->hasFile('fichier')) {
            $fichierPath = $request->file('fichier')->store('rapports', 'public');
            $rapport->fichier = $fichierPath;
        }

        $rapport->update([
            'prisonnier_id' => $request->prisonnier_id,
            'rapport' => $request->rapport,
            'date_rapport' => $request->date_rapport,
        ]);

        return redirect()->route('doctor.rapports.index')->with('success', 'Rapport médical mis à jour avec succès.');
    }

    /**
     * Supprimer un rapport.
     */
    public function destroy(Rapport $rapport)
    {
        if ($rapport->fichier && file_exists(public_path('storage/' . $rapport->fichier))) {
            unlink(public_path('storage/' . $rapport->fichier));
        }

        $rapport->delete();

        return redirect()->route('doctor.rapports.index')->with('success', 'Rapport supprimé.');
    }
}
