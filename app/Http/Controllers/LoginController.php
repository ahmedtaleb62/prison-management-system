<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('Admin.users.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'matricule' => 'required|string',
            'phone' => 'required|string',
        ]);

        $user = User::where('matricule', $request->matricule)
                    ->where('phone', $request->phone)
                    ->first();

        if ($user) {
            Auth::login($user);

            switch ($user->role) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'doctor':
                    return redirect()->route('doctor.dashboard');
                case 'lawyer':
                    return redirect()->route('lawyer.dashboard');
                case 'officer':
                    return redirect()->route('officier.dashboard');
                default:
                    Auth::logout();
                    return redirect()->route('login')->withErrors([
                        'matricule' => 'Rôle non autorisé.',
                    ]);
            }
        }

        return back()->withErrors([
            'matricule' => 'Matricule ou téléphone incorrect.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('index');
    }
}

