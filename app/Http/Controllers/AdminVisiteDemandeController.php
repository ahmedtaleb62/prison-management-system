<?php

namespace App\Http\Controllers;

use App\Models\DemandeVisite;
use Illuminate\Http\Request;

class AdminVisiteDemandeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $demandes = DemandeVisite::with('prisonnier', 'demandeur')->latest()->get();
        return view('Admin.demande.index', compact('demandes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'statut' => 'required|in:acceptee,refusee',
        'date_validee' => 'required|date',
        'remarque'=>'required|string',
    ]);

    $demande = DemandeVisite::findOrFail($id);
    $demande->statut = $request->statut;
     $demande->remarque = $request->remarque;
    $demande->date_validee = $request->date_validee;
    $demande->save();

    return redirect()->back()->with('success', 'Demande mise à jour avec succès.');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
