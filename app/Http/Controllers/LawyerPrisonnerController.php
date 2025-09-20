<?php

namespace App\Http\Controllers;

use App\Models\Prisonnier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LawyerPrisonnerController extends Controller
{
     public function index()
    {
        $avocatId = Auth::id();

        $prisonniers = Prisonnier::where('avocat_id', $avocatId)->get();

        return view('Lawyer.prisonniers.index', compact('prisonniers'));
    }
}
