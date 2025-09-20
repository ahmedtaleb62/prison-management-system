<?php

use App\Http\Controllers\DemandeDoctorController;
use App\Http\Controllers\DemandeVisiteController;
use App\Http\Controllers\DoctorDashboarController;

use App\Http\Controllers\MedecinPrisonnierController;
use App\Http\Controllers\RapportMedicalController;
use Illuminate\Support\Facades\Route;

Route::prefix('doctor')->name('doctor.')->group(function () {

Route::get('dashboard' , [DoctorDashboarController::class , 'index'])->name('dashboard');

//rapport route

Route::resource('rapports' , RapportMedicalController::class);
//medecin prisonniers
 Route::resource('prisonniers', MedecinPrisonnierController::class);

 //route de demande

 Route::resource('/demande' , DemandeDoctorController::class);
});
