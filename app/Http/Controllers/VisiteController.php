<?php

namespace App\Http\Controllers;

use App\Models\Visite;
use App\Models\Prisonnier;
use Illuminate\Http\Request;

class VisiteController extends Controller
{
    public function index()
    {
        $visites = Visite::with('prisonnier')->latest()->get();
        return view('Admin.visites.index', compact('visites'));
    }

    public function create()
    {
        $prisonniers = Prisonnier::all();
        return view('Admin.visites.create', compact('prisonniers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'prisonnier_id' => 'required|exists:prisonniers,id',
            'nom_visiteur' => 'required|string',
            'relation' => 'required|string',
            'date_visite' => 'required|date',
            'remarques' => 'nullable|string',
        ]);

        Visite::create($request->all());

        return redirect()->route('admin.visites.index')->with('success', 'Visite enregistrée avec succès.');
    }


    public function edit($id){
         
    }
    public function show(Visite $visite)
    {
        return view('Admin.visites.show', compact('visite'));
    }

    public function destroy(Visite $visite)
    {
        $visite->delete();
        return redirect()->route('admin.visites.index')->with('success', 'Visite supprimée.');
    }
}
