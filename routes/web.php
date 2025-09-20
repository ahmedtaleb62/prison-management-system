<?php
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminRapportController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminVisiteDemandeController;
use App\Http\Controllers\CelluleController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LawyerController;
use App\Http\Controllers\OfficierController;
use App\Http\Controllers\PrisonnierController;
use App\Http\Controllers\VisiteController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {

    // Routes for guests (غير مسجلين)
    Route::middleware('guest:admin')->group(function () {
        Route::get('login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('login', [AdminAuthController::class, 'login'])->name('login.submit');
    });



    // Routes for authenticated admins
    Route::middleware('admin.auth')->group(function () {


        //dashboard route
        Route::get('dashboard', [AdminAuthController::class, 'dashboard'])->name('dashboard');


        //get prisonniers
        Route::resource('prisonniers', PrisonnierController::class);
        Route::get('/prisonniers/print/{id}', [PrisonnierController::class, 'print'])->name('prisonniers.print');
        //get lawyers
        Route::resource('lawyers', LawyerController::class);
        //get docteurs
        Route::resource('docteurs', DoctorController::class);
        //get officiers
        Route::resource('officiers', OfficierController::class);
        //create users
        Route::resource('users', AdminUserController::class);

        //cellules route
        Route::resource('cellules', CelluleController::class);
        //Visites routes
        Route::resource('visites', VisiteController::class);
        //route demande

        Route::resource('demande' , AdminVisiteDemandeController::class);

        //route logout
        Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');

        //rapport admin route
        Route::get('rapports', [AdminRapportController::class, 'index'])->name('rapports');
        Route::delete('rapport/{id}', [AdminRapportController::class, 'destroy'])->name('rapports.destroy');


    });
});




//login users



Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/', [FrontendController::class, 'index'])->name('index');
