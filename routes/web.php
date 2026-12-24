<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfController;

// Routes publiques
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login'); // Page de connexion
Route::post('/login', [AuthController::class, 'login']); // Traitement du formulaire de connexion
Route::get('/signup', [AuthController::class, 'showSignupForm'])->name('signup'); // Page d'inscription
Route::post('/signup', [AuthController::class, 'signup']); // Traitement du formulaire d'inscription

// Routes protégées par l'authentification
Route::middleware(['auth'])->group(function () {
    // Routes pour l'administration
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index'); // Liste des professeurs
        Route::post('/store', [AdminController::class, 'store'])->name('store'); // Ajouter un professeur
        Route::delete('/{id}', [AdminController::class, 'destroy'])->name('destroy'); // Supprimer un professeur
        Route::put('/{id}', [AdminController::class, 'update'])->name('update'); // Mettre à jour un professeur
        Route::put('/update-schedule/{id}', [AdminController::class, 'updateSchedule'])->name('updateSchedule'); // Mettre à jour un emploi du temps
    });
    

    // Routes pour les professeurs
    Route::prefix('prof')->name('prof.')->group(function () {
        Route::get('/', [ProfController::class, 'index'])->name('index'); // Page principale des professeurs

        // Ajouter les routes pour l'édition et la mise à jour des rapports
        Route::get('/edit-report/{reportId}', [ProfController::class, 'editReport'])->name('editReport'); // Page d'édition d'un rapport
        Route::put('/update-report/{reportId}', [ProfController::class, 'updateReport'])->name('updateReport'); // Mettre à jour un rapport
    });

    // Route de déconnexion
    Route::post('/logout', function () {
        auth()->logout();
        return redirect('/login'); // Redirection vers la page de connexion
    })->name('logout');
});
