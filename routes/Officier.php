<?php
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\OfficierDashboardController;
use App\Http\Controllers\OfficierPrisonnierController;
use App\Http\Controllers\OfficierVisiteController;
use Illuminate\Support\Facades\Route;

Route::prefix('officier')->name('officier.')->group(function () {

Route::get('dashboard' , [OfficierDashboardController::class , 'index'])->name('dashboard');

//officier prison
Route::resource('prisonniers', OfficierPrisonnierController::class);
//officier visite
Route::get('visites', [OfficierVisiteController::class, 'index'])->name('visites');


});
