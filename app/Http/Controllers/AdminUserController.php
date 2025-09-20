<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();
        return view('Admin.users.index' , compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
  public function create()
{
    return view('Admin.users.create'); // فورم إضافة مستخدم
}

public function store(Request $request)
{
    $validated = $request->validate([
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'role' => 'required|in:admin,officer,doctor,lawyer',
        'matricule' => 'required|string|unique:users,matricule',
        'phone' => 'required|string|unique:users,phone',
        // كلمة المرور تساوي الرقم التسجيلي مبدئياً
    ]);

    User::create([
        'nom' => $validated['nom'],
        'prenom' => $validated['prenom'],
        'role' => $validated['role'],
        'matricule' => $validated['matricule'],
        'phone' => $validated['phone'],
        'password' => $validated['matricule'], // كلمة المرور تساوي رقم التسجيل (يتم تشفيرها تلقائياً)
    ]);

    return redirect()->route('admin.users.index')->with('success', 'تم إضافة المستخدم بنجاح');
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
