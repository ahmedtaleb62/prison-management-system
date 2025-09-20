<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        Admin::create([
            'nom' => 'admin',
            'prenom' => 'admin',
            'matricule' => 'ADMIN001',
            'password' => Hash::make('password123'), // غير كلمة السر حسب الحاجة
        ]);
    }
}
