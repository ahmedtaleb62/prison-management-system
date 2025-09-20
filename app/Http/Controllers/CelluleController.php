<?php

namespace App\Http\Controllers;

use App\Models\Cellule;
use Illuminate\Http\Request;


class CelluleController extends Controller
{
    public function index()
    {
        $cellules = Cellule::withCount('prisonniers')->get();
        return view('Admin.cellules.index', compact('cellules'));
    }

    public function create()
    {
        return view('Admin.cellules.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|unique:cellules',
            'capacite' => 'required|integer|min:1',
        ]);

        Cellule::create($request->all());

        return redirect()->route('admin.cellules.index')->with('success', 'Cellule ajoutée avec succès.');
    }

    public function show(Cellule $cellule)
    {
        // $prisonniers = $cellule->prisonniers;
        // return view('Admin.cellules.show', compact('cellule', 'prisonniers'));
    }

    public function edit(Cellule $cellule)
    {
        return view('Admin.cellules.edit', compact('cellule'));
    }

    public function update(Request $request, Cellule $cellule)
    {
        $request->validate([
            'nom' => 'required|string|unique:cellules,nom,' . $cellule->id,
            'capacite' => 'required|integer|min:1',
        ]);

        $cellule->update($request->all());

        return redirect()->route('admin.cellules.index')->with('success', 'Cellule mise à jour.');
    }

    public function destroy(Cellule $cellule)
    {
        $cellule->delete();
        return redirect()->route('admin.cellules.index')->with('success', 'Cellule supprimée.');
    }
}
