<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{

       public function dashboard()
{
    
    return view('admin.dashboard', [
        // 'totalPrisonniers' => \App\Models\Prisonnier::count(),
        'totalOfficiers' => User::where('role', 'officier')->count(),
        'totalAvocats' => User::where('role', 'avocat')->count(),
        'totalMedecins' => User::where('role', 'medecin')->count(),
    ]);
}
    public function showLoginForm()
    {
        return view('Admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'matricule' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard')); // تأكد من وجود هذه الـ route
        }

        return back()->withErrors([
            'matricule' => 'رقم التسجيل أو كلمة المرور غير صحيحة.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(route('admin.login'));
    }
}

