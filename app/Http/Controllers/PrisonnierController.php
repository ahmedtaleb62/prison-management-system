<?php

namespace App\Http\Controllers;

use App\Models\Prisonnier;
use App\Models\Cellule;
use App\Models\User;
use Barryvdh\DomPDF\PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;


class PrisonnierController extends Controller
{
    /**
     * Afficher la liste des prisonniers.
     */
    public function index()
    {
        $prisonniers = Prisonnier::with('cellule', 'avocat', 'officier', 'medecin', 'visites')->get();
        return view('Admin.prisonner.index', compact('prisonniers'));
    }

    /**
     * Afficher le formulaire de création d’un nouveau prisonnier.
     */
    public function create()
    {
        $cellules = Cellule::all();
        $avocats = User::where('role', 'lawyer')->get();
        $officiers = User::where('role', 'officer')->get();
        $medecins = User::where('role', 'doctor')->get();

        return view('Admin.prisonner.create', compact('cellules', 'avocats', 'officiers', 'medecins'));
    }

    /**
     * Enregistrer un nouveau prisonnier dans la base de données.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'sex' => 'required|string',
            'date_naissance' => 'required|date',
            'crime' => 'required|string',
            'date_arrestation' => 'required|date',
            'cellule_id' => 'required|exists:cellules,id',
            'avocat_id' => 'nullable|exists:users,id',
            'officier_id' => 'required|exists:users,id',
            'medecin_id' => 'nullable|exists:users,id',
            'etat' => 'required|in:en attente de jugement,condamné,libéré',
            'date_fin_peine' => 'nullable|date|after:date_arrestation',
        ]);

        // Mise à jour automatique de l’état si la peine est terminée
        if ($request->etat === 'condamné' && $request->date_fin_peine) {
            if (Carbon::parse($request->date_fin_peine)->isPast()) {
                $request->merge(['etat' => 'libéré']);
            }
        }

        Prisonnier::create($request->all());

        return redirect()->route('admin.prisonniers.index')->with('success', 'Le prisonnier a été ajouté avec succès.');
    }

    /**
     * Afficher les détails d’un prisonnier.
     */
    public function show(Prisonnier $prisonnier)
    {
        return view('Admin.prison.show', compact('prisonnier'));
    }

    /**
     * Afficher le formulaire d’édition des données du prisonnier.
     */
    public function edit(Prisonnier $prisonnier)
    {
        $cellules = Cellule::all();
        $avocats = User::where('role', 'avocat')->get();
        $officiers = User::where('role', 'officier')->get();
        $medecins = User::where('role', 'medecin')->get();

        return view('Admin.prisonner.edit', compact('prisonnier', 'cellules', 'avocats', 'officiers', 'medecins'));
    }

    /**
     * Mettre à jour les données du prisonnier.
     */
    public function update(Request $request, Prisonnier $prisonnier)
    {
        $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'sex' => 'required|string',
            'date_naissance' => 'required|date',
             'crime' => 'required|string',
            'date_arrestation' => 'required|date',
            'cellule_id' => 'required|exists:cellules,id',
            'avocat_id' => 'nullable|exists:users,id',
            'officier_id' => 'required|exists:users,id',
            'medecin_id' => 'nullable|exists:users,id',
            'etat' => 'required|in:en attente de jugement,condamné,libéré',
            'date_fin_peine' => 'nullable|date|after:date_arrestation',
        ]);

        // Mise à jour automatique de l’état
        if ($request->etat === 'condamné' && $request->date_fin_peine) {
            if (Carbon::parse($request->date_fin_peine)->isPast()) {
                $request->merge(['etat' => 'libéré']);
            }
        }

        $prisonnier->update($request->all());

        return redirect()->route('admin.prisonniers.index')->with('success', 'Les données du prisonnier ont été mises à jour.');
    }

    /**
     * Supprimer un prisonnier.
     */
    public function destroy(Prisonnier $prisonnier)
    {
        $prisonnier->delete();
        return redirect()->route('admin.prisonniers.index')->with('success', 'Le prisonnier a été supprimé.');
    }

    public function print($id)
{
    $prisonnier = Prisonnier::findOrFail($id);
    $pdf =PDF::loadView('Admin.prisonner.print', compact('prisonnier'));
    return $pdf->download('prisonnier-'.$prisonnier->matricule.'.pdf');
}
}
