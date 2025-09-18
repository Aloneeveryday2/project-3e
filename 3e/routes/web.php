<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\ProfesseurController;
use App\Http\Controllers\ClasseController;
use App\Http\Controllers\CoordinateurController;
use App\Http\Controllers\EmploiDuTempsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PresenceController;
use App\Http\Controllers\ParentController;
use App\Http\Controllers\CoordinateurDashboardController;
use App\Models\Coordinateur;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Routes Admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboardAdmin'])->name('dashboard');
    Route::get('/etudiants', [EtudiantController::class, 'index'])->name('etudiants.index');
    Route::get('/etudiants/crée-un-étudiant', [EtudiantController::class, 'create'])->name('etudiants.create');
    Route::post('/etudiants', [EtudiantController::class, 'store'])->name('etudiants.store');
    Route::get('/etudiants/{etudiant}', [EtudiantController::class, 'show'])->name('etudiants.show');
    Route::get('/etudiants/{etudiant}/modifier', [EtudiantController::class, 'edit'])->name('etudiants.edit');
    Route::put('/etudiants/{etudiant}', [EtudiantController::class, 'update'])->name('etudiants.update');
    Route::delete('/etudiants/{etudiant}', [EtudiantController::class, 'destroy'])->name('etudiants.destroy');

    Route::get('/professeur', [ProfesseurController::class, 'index'])->name('professeur.index');
    Route::get('/professeur/crée-un-professeur', [ProfesseurController::class, 'create'])->name('professeur.create');
    Route::post('/professeur', [ProfesseurController::class, 'store'])->name('professeur.store');
    Route::get('/professeur/{professeur}', [ProfesseurController::class, 'show'])->name('professeur.show');
    Route::get('/professeur/{professeur}/modifier', [ProfesseurController::class, 'edit'])->name('professeur.edit');
    Route::put('/professeur/{professeur}', [ProfesseurController::class, 'update'])->name('professeur.update');
    Route::delete('/professeur/{professeur}', [ProfesseurController::class, 'destroy'])->name('professeur.destroy');

    Route::get('/coordinateur', [CoordinateurController::class, 'index'])->name('coordinateur.index');
    Route::get('/coordinateur/crée-un-enseignant', [CoordinateurController::class, 'create'])->name('coordinateur.create');
    Route::post('/coordinateur', [CoordinateurController::class, 'store'])->name('coordinateur.store');
    Route::get('/coordinateur/{enseignant}', [CoordinateurController::class, 'show'])->name('coordinateur.show');
    Route::get('/coordinateur/{enseignant}/modifier', [CoordinateurController::class, 'edit'])->name('coordinateur.edit');
    Route::put('/coordinateur/{enseignant}', [CoordinateurController::class, 'update'])->name('coordinateur.update');
    Route::delete('/coordinateur/{enseignant}', [CoordinateurController::class, 'destroy'])->name('coordinateur.destroy');

    Route::get('/parent', [ParentController::class, 'index'])->name('parent.index');
    Route::get('/parent/crée-un-parent', [ParentController::class, 'create'])->name('parent.create');
    Route::post('/parent', [ParentController::class, 'store'])->name('parent.store');
    Route::get('/parent/{parent}', [ParentController::class, 'show'])->name('parent.show');
    Route::get('/parent/{parent}/modifier', [ParentController::class, 'edit'])->name('parent.edit');
    Route::put('/parent/{parent}', [ParentController::class, 'update'])->name('parent.update');
    Route::delete('/parent/{parent}', [ParentController::class, 'destroy'])->name('parent.destroy');

    // Routes pour les classes
    Route::get('/classes', [ClasseController::class, 'index'])->name('classes.index');
    Route::get('/classes/create', [ClasseController::class, 'create'])->name('classes.create');
    Route::post('/classes', [ClasseController::class, 'store'])->name('classes.store');
    Route::get('/classes/{classe}', [ClasseController::class, 'show'])->name('classes.show');
    Route::get('/classes/{classe}/edit', [ClasseController::class, 'edit'])->name('classes.edit');
    Route::put('/classes/{classe}', [ClasseController::class, 'update'])->name('classes.update');
    Route::delete('/classes/{classe}', [ClasseController::class, 'destroy'])->name('classes.destroy');
    Route::get('/classes/stats', [ClasseController::class, 'getStats'])->name('classes.stats');

    Route::resource('emploi-du-temps', EmploiDuTempsController::class);
    Route::resource('presences', PresenceController::class);
});

// Routes des dashboards spécifiques par rôle
Route::get('/coordinateur/dashboard', [CoordinateurController::class, 'coordinateurDashboard'])->name('coordinateurs.dashboard');
Route::get('/etudiant/dashboard', [EtudiantController::class, 'etudiantDashboard'])->name('etudiants.dashboard');
Route::get('/professeur/dashboard', [ProfesseurController::class, 'professeurDashboard'])->name('professeur.dashboard');
Route::get('/parent/dashboard', [ParentController::class, 'parentDashboard'])->name('parent.dashboard');

// Routes pour les étudiants
Route::middleware(['auth'])->prefix('etudiant')->name('etudiants.')->group(function () {
    Route::get('/emploi-du-temps', [EtudiantController::class, 'emploiDuTemps'])->name('emploi-du-temps');
    Route::get('/absences', [EtudiantController::class, 'absences'])->name('absences');
    Route::get('/assiduite', [EtudiantController::class, 'assiduite'])->name('assiduite');
});

Route::get('/coordinateur/etudiants', [CoordinateurDashboardController::class, 'etudiants'])->name('coordinateurs.etudiants');
Route::get('/coordinateur/emploi-du-temps', [CoordinateurDashboardController::class, 'emploiDuTemps'])->name('coordinateurs.emploi-du-temps');
Route::get('/coordinateur/presences', [CoordinateurDashboardController::class, 'presences'])->name('coordinateurs.presences');
Route::post('/coordinateur/presences', [CoordinateurDashboardController::class, 'storePresences'])->name('coordinateurs.presences.store');
Route::get('/coordinateur/statistiques', [CoordinateurDashboardController::class, 'statistiques'])->name('coordinateurs.statistiques');
Route::get('/coordinateur/justifications', [CoordinateurDashboardController::class, 'justifications'])->name('coordinateurs.justifications');
Route::get('/coordinateur/modules', [CoordinateurDashboardController::class, 'modules'])->name('coordinateurs.modules');
Route::post('/coordinateur/modules', [CoordinateurDashboardController::class, 'storeModule'])->name('coordinateurs.modules.store');
Route::put('/coordinateur/modules/{module}', [CoordinateurDashboardController::class, 'updateModule'])->name('coordinateurs.modules.update');
Route::delete('/coordinateur/modules/{module}', [CoordinateurDashboardController::class, 'deleteModule'])->name('coordinateurs.modules.delete');
Route::post('/coordinateur/emploi-du-temps/store', [CoordinateurDashboardController::class, 'storeEmploiDuTemps'])->name('coordinateurs.emploi-du-temps.store');

Route::get('/coordinateur/emploi-du-temps/seance', [CoordinateurDashboardController::class, 'createSeance'])->name('coordinateur.seance');

// Routes pour les professeurs
Route::middleware(['auth'])->prefix('professeur')->name('professeur.')->group(function () {
    Route::get('/seances', [ProfesseurController::class, 'seances'])->name('seances');
    Route::get('/seances/{seance}/presences', [ProfesseurController::class, 'presences'])->name('seances.presences');
    Route::post('/seances/{seance}/presences', [ProfesseurController::class, 'storePresences'])->name('seances.presences.store');
    Route::put('/seances/{seance}/presences/{presence}', [ProfesseurController::class, 'updatePresence'])->name('seances.presences.update');
    Route::get('/statistiques', [ProfesseurController::class, 'statistiques'])->name('statistiques');
});

// Routes pour les parents
Route::middleware(['auth'])->prefix('parent')->name('parents.')->group(function () {
    Route::get('/absences', [ParentController::class, 'absences'])->name('absences');
    Route::get('/emploi-du-temps', [ParentController::class, 'emploiDuTemps'])->name('emploi-du-temps');
    Route::get('/assiduite', [ParentController::class, 'assiduite'])->name('assiduite');
    Route::get('/dashboard/parents', [ParentController::class, 'parentDashboard'])->name('dashboard');
});

require __DIR__.'/auth.php';
