<?php

namespace App\Http\Controllers;
use App\Models\Prisonnier;
use App\Models\Rapport;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class DoctorDashboarController extends Controller
{
    /**
     * Display a listing of the resource.
     */

public function index()
{
    $medecinId = Auth::id();

    // Nombre de prisonniers associés à ce médecin
    $nombrePrisonniers = Prisonnier::where('medecin_id', $medecinId)->count();

    // Nombre de rapports créés par ce médecin
    $nombreRapports = Rapport::where('medecin_id', $medecinId)->count();

    return view('Doctor.dashboard', compact('nombrePrisonniers', 'nombreRapports'));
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

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
