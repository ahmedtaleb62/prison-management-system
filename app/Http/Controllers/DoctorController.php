<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = User::where('role', 'doctor')->get();
        return view('admin.doctors.index', compact('doctors'));
    }

    public function edit(string $id)
    {
        $doctor = User::where('role', 'doctor')->findOrFail($id);
        return view('admin.doctors.edit', compact('doctor'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'matricule' => 'required|string|max:50',
            'phone' => 'required|string|max:20',
        ]);

        $doctor = User::where('role', 'doctor')->findOrFail($id);
        $doctor->update([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'matricule' => $request->matricule,
            'phone' => $request->phone,
        ]);

        return redirect()->route('admin.docteurs.index')->with('success', 'Médecin mis à jour avec succès.');
    }

    public function destroy(string $id)
    {
        $doctor = User::where('role', 'doctor')->findOrFail($id);
        $doctor->delete();

        return redirect()->route('admin.docteurs.index')->with('success', 'Médecin supprimé avec succès.');
    }
}
