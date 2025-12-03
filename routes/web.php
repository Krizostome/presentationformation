<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\FormationController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FormationController as AdminFormationController;
use App\Http\Controllers\Admin\ModuleController as AdminModuleController;
use App\Http\Controllers\Admin\InscriptionController as AdminInscriptionController;
use App\Http\Controllers\Admin\AvisController as AdminAvisController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Page d'accueil publique
Route::get('/', [HomeController::class, 'index'])->name('home');

// Routes publiques des formations
Route::get('/formations', [FormationController::class, 'index'])->name('formations.index');
Route::get('/formations/{formation}', [FormationController::class, 'show'])->name('formations.show');

// Routes d'inscription (nécessitent une authentification)
Route::middleware('auth')->group(function () {
    Route::get('/inscriptions/{formation}/create', [InscriptionController::class, 'create'])->name('inscriptions.create');
    Route::post('/inscriptions', [InscriptionController::class, 'store'])->name('inscriptions.store');
    Route::get('/inscriptions/{inscription}/paiement', [InscriptionController::class, 'paiement'])->name('inscriptions.paiement');
    Route::post('/inscriptions/{inscription}/process-payment', [InscriptionController::class, 'processPayment'])->name('inscriptions.process-payment');
});

// Dashboard utilisateur connecté
Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

// Profil utilisateur
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/mes-inscriptions', [ProfileController::class, 'inscriptions'])->name('profile.inscriptions');
});

// Routes Admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // CRUD Formations
    Route::resource('formations', AdminFormationController::class);
    
    // CRUD Modules
    Route::resource('modules', AdminModuleController::class);
    
    // CRUD Inscriptions
    Route::resource('inscriptions', AdminInscriptionController::class);
    
    // CRUD Avis
    Route::resource('avis', AdminAvisController::class);
    
    // CRUD Users
    Route::resource('users', AdminUserController::class);
});

require __DIR__.'/auth.php';







