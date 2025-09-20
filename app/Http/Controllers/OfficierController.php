<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class OfficierController extends Controller
{
    public function index()
    {
        $officiers = User::where('role', 'officer')->get();
        return view('admin.officiers.index', compact('officiers'));
    }

    public function edit(string $id)
    {
        $officier = User::where('role', 'officer')->findOrFail($id);
        return view('admin.officiers.edit', compact('officier'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'matricule' => 'required|string|max:50',
            'phone' => 'required|string|max:20',
        ]);

        $officier = User::where('role', 'officer')->findOrFail($id);
        $officier->update([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'matricule' => $request->matricule,
            'phone' => $request->phone,
        ]);

        return redirect()->route('admin.officiers.index')->with('success', 'Officier mis à jour avec succès.');
    }

    public function destroy(string $id)
    {
        $officier = User::where('role', 'officer')->findOrFail($id);
        $officier->delete();

        return redirect()->route('admin.officiers.index')->with('success', 'Officier supprimé avec succès.');
    }
}
