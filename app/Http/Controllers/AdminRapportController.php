<?php

namespace App\Http\Controllers;

use App\Models\Rapport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminRapportController extends Controller
{
      public function index()
    {
        // Récupérer tous les rapports avec relations
        $rapports = Rapport::with(['prisonnier', 'medecin'])->latest()->get();

        return view('Admin.rapports.index', compact('rapports'));
    }

 public function destroy($id)
{
    $rapport = Rapport::findOrFail($id);

    // Supprimer le fichier s'il existe
    if ($rapport->fichier && Storage::exists('public/' . $rapport->fichier)) {
        Storage::delete('public/' . $rapport->fichier);
    }

    $rapport->delete();

    return redirect()->back()->with('success', 'Rapport supprimé avec succès.');
}


}
