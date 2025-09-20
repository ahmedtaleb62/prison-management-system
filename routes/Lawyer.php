<?php

use App\Http\Controllers\DemandeVisiteController;
use App\Http\Controllers\LawyerDashboarController;

use App\Http\Controllers\LawyerDemandeController;
use App\Http\Controllers\LawyerPrisonnerController;
use Illuminate\Support\Facades\Route;

Route::prefix('lawyer')->name('lawyer.')->group(function () {

Route::get('dashboard' , [LawyerDashboarController::class , 'index'])->name('dashboard');
//route de demande
 Route::resource('/demande' , LawyerDemandeController::class);
 //lawyer prisonnier route
 Route::get('prisonniers' , [LawyerPrisonnerController::class, 'index'])->name('prisonniers');

});
