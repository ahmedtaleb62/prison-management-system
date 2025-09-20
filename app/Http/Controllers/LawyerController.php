<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class LawyerController extends Controller
{
    public function index()
    {
        $lawyers = User::where('role', 'lawyer')->get();
        return view('admin.lawyers.index', compact('lawyers'));
    }

    public function edit(string $id)
    {
        $lawyer = User::where('role', 'lawyer')->findOrFail($id);
        return view('admin.lawyers.edit', compact('lawyer'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'matricule' => 'required|string|max:50',
            'phone' => 'required|string|max:20',
        ]);

        $lawyer = User::where('role', 'lawyer')->findOrFail($id);
        $lawyer->update([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'matricule' => $request->matricule,
            'phone' => $request->phone,
        ]);

        return redirect()->route('admin.lawyers.index')->with('success', 'Avocat mis à jour avec succès.');
    }

    public function destroy(string $id)
    {
        $lawyer = User::where('role', 'lawyer')->findOrFail($id);
        $lawyer->delete();

        return redirect()->route('admin.lawyers.index')->with('success', 'Avocat supprimé avec succès.');
    }
}
