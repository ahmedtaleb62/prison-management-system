<?php
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminUserController;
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

        //users route
        Route::resource('users', AdminUserController::class);
        //route logout
        Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');
    });
});
