<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EtudiantController;
use App\Http\Controllers\Api\ProfesseurController;
use App\Http\Controllers\Api\PresenceController;
use App\Http\Controllers\Api\EmploiDuTempsController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Routes publiques (sans authentification)
Route::prefix('v1')->group(function () {
    // Authentification
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::get('/auth/roles', [AuthController::class, 'roles']);
});

// Routes protégées (avec authentification)
Route::prefix('v1')->middleware('auth:web')->group(function () {
    
    // Authentification
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });

    // Étudiants
    Route::prefix('etudiants')->group(function () {
        Route::get('/', [EtudiantController::class, 'index']);
        Route::post('/', [EtudiantController::class, 'store']);
        Route::get('/statistiques', [EtudiantController::class, 'statistiques']);
        Route::get('/mon-profil', [EtudiantController::class, 'monProfil']);
        Route::get('/{id}', [EtudiantController::class, 'show']);
        Route::put('/{id}', [EtudiantController::class, 'update']);
        Route::delete('/{id}', [EtudiantController::class, 'destroy']);
    });

    // Professeurs
    Route::prefix('professeurs')->group(function () {
        Route::get('/', [ProfesseurController::class, 'index']);
        Route::post('/', [ProfesseurController::class, 'store']);
        Route::get('/statistiques', [ProfesseurController::class, 'statistiques']);
        Route::get('/mon-profil', [ProfesseurController::class, 'monProfil']);
        Route::get('/{id}', [ProfesseurController::class, 'show']);
        Route::put('/{id}', [ProfesseurController::class, 'update']);
        Route::delete('/{id}', [ProfesseurController::class, 'destroy']);
        Route::get('/{id}/seances', [ProfesseurController::class, 'seances']);
    });

    // Présences
    Route::prefix('presences')->group(function () {
        Route::post('/marquer', [PresenceController::class, 'marquerPresence']);
        Route::post('/marquer-multiples', [PresenceController::class, 'marquerPresencesMultiples']);
        Route::get('/seance/{seanceId}', [PresenceController::class, 'getPresencesSeance']);
        Route::get('/etudiant/{etudiantId}', [PresenceController::class, 'getPresencesEtudiant']);
        Route::get('/statistiques', [PresenceController::class, 'getStatistiquesPresence']);
    });

    // Emploi du temps
    Route::prefix('emploi-du-temps')->group(function () {
        Route::get('/', [EmploiDuTempsController::class, 'index']);
        Route::get('/aujourd-hui', [EmploiDuTempsController::class, 'aujourdhui']);
        Route::get('/semaine', [EmploiDuTempsController::class, 'semaine']);
        Route::get('/classes', [EmploiDuTempsController::class, 'classes']);
        Route::get('/modules', [EmploiDuTempsController::class, 'modules']);
    });

    // Routes génériques pour les ressources
    Route::apiResource('etudiants', EtudiantController::class)->except(['index', 'store', 'show', 'update', 'destroy']);
    Route::apiResource('professeurs', ProfesseurController::class)->except(['index', 'store', 'show', 'update', 'destroy']);
});

// Routes de test (à supprimer en production)
Route::prefix('v1/test')->group(function () {
    Route::get('/ping', function () {
        return response()->json([
            'success' => true,
            'message' => 'API fonctionnelle',
            'timestamp' => now(),
            'version' => '1.0.0'
        ]);
    });
    
    Route::get('/auth-test', function (Request $request) {
        return response()->json([
            'success' => true,
            'message' => 'Test d\'authentification',
            'authenticated' => Auth::check(),
            'user' => Auth::user(),
            'timestamp' => now()
        ]);
    })->middleware('auth:web');
});

// Documentation des endpoints
Route::get('/v1/docs', function () {
    return response()->json([
        'api_version' => '1.0.0',
        'endpoints' => [
            'auth' => [
                'POST /api/v1/auth/login' => 'Connexion utilisateur',
                'POST /api/v1/auth/register' => 'Inscription utilisateur',
                'POST /api/v1/auth/logout' => 'Déconnexion utilisateur',
                'GET /api/v1/auth/me' => 'Informations utilisateur connecté',
                'GET /api/v1/auth/roles' => 'Liste des rôles disponibles'
            ],
            'etudiants' => [
                'GET /api/v1/etudiants' => 'Liste des étudiants avec filtres',
                'POST /api/v1/etudiants' => 'Créer un étudiant',
                'GET /api/v1/etudiants/{id}' => 'Détails d\'un étudiant',
                'PUT /api/v1/etudiants/{id}' => 'Modifier un étudiant',
                'DELETE /api/v1/etudiants/{id}' => 'Supprimer un étudiant',
                'GET /api/v1/etudiants/statistiques' => 'Statistiques des étudiants',
                'GET /api/v1/etudiants/mon-profil' => 'Profil de l\'étudiant connecté'
            ],
            'professeurs' => [
                'GET /api/v1/professeurs' => 'Liste des professeurs avec filtres',
                'POST /api/v1/professeurs' => 'Créer un professeur',
                'GET /api/v1/professeurs/{id}' => 'Détails d\'un professeur',
                'PUT /api/v1/professeurs/{id}' => 'Modifier un professeur',
                'DELETE /api/v1/professeurs/{id}' => 'Supprimer un professeur',
                'GET /api/v1/professeurs/statistiques' => 'Statistiques des professeurs',
                'GET /api/v1/professeurs/mon-profil' => 'Profil du professeur connecté',
                'GET /api/v1/professeurs/{id}/seances' => 'Séances d\'un professeur'
            ],
            'presences' => [
                'POST /api/v1/presences/marquer' => 'Marquer une présence',
                'POST /api/v1/presences/marquer-multiples' => 'Marquer plusieurs présences',
                'GET /api/v1/presences/seance/{seanceId}' => 'Présences d\'une séance',
                'GET /api/v1/presences/etudiant/{etudiantId}' => 'Présences d\'un étudiant',
                'GET /api/v1/presences/statistiques' => 'Statistiques de présence'
            ],
            'emploi_du_temps' => [
                'GET /api/v1/emploi-du-temps' => 'Emploi du temps selon le rôle',
                'GET /api/v1/emploi-du-temps/aujourd-hui' => 'Emploi du temps d\'aujourd\'hui',
                'GET /api/v1/emploi-du-temps/semaine' => 'Emploi du temps de la semaine',
                'GET /api/v1/emploi-du-temps/classes' => 'Liste des classes',
                'GET /api/v1/emploi-du-temps/modules' => 'Liste des modules'
            ]
        ],
        'authentication' => [
            'type' => 'Session-based',
            'middleware' => 'auth:web',
            'note' => 'Utilisez /api/v1/auth/login pour vous authentifier'
        ],
        'response_format' => [
            'success' => [
                'success' => true,
                'message' => 'Message de succès',
                'data' => 'Données de réponse'
            ],
            'error' => [
                'success' => false,
                'message' => 'Message d\'erreur',
                'errors' => 'Détails des erreurs (optionnel)'
            ]
        ]
    ]);
});