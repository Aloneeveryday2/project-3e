<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\Role;
use App\Models\Etudiant;
use App\Models\Professeur;
use App\Models\Coordinateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends BaseApiController
{
    /**
     * Connexion utilisateur
     */
    public function login(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'mot_de_passe' => 'required|min:6',
            ]);

            if ($validator->fails()) {
                return $this->errorResponse('Données invalides', 422, $validator->errors());
            }

            $credentials = [
                'email' => $request->email,
                'password' => $request->mot_de_passe
            ];

            if (Auth::attempt($credentials)) {
                $user = Auth::user();
                $user = User::with('role')->find($user->user_id);
                
                return $this->successResponse([
                    'user' => $user,
                    'token' => $request->session()->token()
                ], 'Connexion réussie');
            }

            return $this->errorResponse('Identifiants incorrects', 401);
            
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de la connexion', 500);
        }
    }

    /**
     * Inscription utilisateur
     */
    public function register(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nom' => 'required|string|max:255',
                'prenom' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'mot_de_passe' => 'required|min:6|confirmed',
                'telephone' => 'required|string|max:20',
                'adresse' => 'nullable|string|max:255',
                'date_naissance' => 'nullable|date',
                'role_id' => 'required|exists:roles,role_id',
            ]);

            if ($validator->fails()) {
                return $this->errorResponse('Données invalides', 422, $validator->errors());
            }

            // Générer matricule
            $matricule = $this->generateMatricule($request->role_id);

            $user = User::create([
                'nom' => $request->nom,
                'prenom' => $request->prenom,
                'email' => $request->email,
                'mot_de_passe' => Hash::make($request->mot_de_passe),
                'telephone' => $request->telephone,
                'adresse' => $request->adresse,
                'date_naissance' => $request->date_naissance,
                'matricule' => $matricule,
                'role_id' => $request->role_id,
            ]);

            $user->load('role');

            return $this->successResponse($user, 'Inscription réussie', 201);
            
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de l\'inscription', 500);
        }
    }

    /**
     * Déconnexion utilisateur
     */
    public function logout(Request $request)
    {
        try {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            return $this->successResponse(null, 'Déconnexion réussie');
            
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de la déconnexion', 500);
        }
    }

    /**
     * Informations utilisateur connecté
     */
    public function me(Request $request)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) {
            return $authCheck;
        }

        try {
            $user = $this->getAuthenticatedUser();
            $user = User::with('role')->find($user->user_id);
            
            return $this->successResponse($user, 'Informations utilisateur');
            
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de la récupération des informations', 500);
        }
    }

    /**
     * Liste des rôles disponibles
     */
    public function roles()
    {
        try {
            $roles = Role::all();
            
            return $this->successResponse($roles, 'Liste des rôles');
            
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de la récupération des rôles', 500);
        }
    }

    /**
     * Générer un matricule unique
     */
    private function generateMatricule($roleId)
    {
        $year = date('Y');
        $prefixes = [
            1 => 'ETU',
            2 => 'PROF',
            3 => 'COORD',
            4 => 'PAR',
            5 => 'ADM'
        ];
        
        $prefix = ($prefixes[$roleId] ?? 'USER') . $year;
        
        $lastUser = User::where('matricule', 'like', $prefix . '%')
                       ->where('role_id', $roleId)
                       ->orderBy('matricule', 'desc')
                       ->first();
        
        if ($lastUser) {
            $lastNumber = (int) substr($lastUser->matricule, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        $matricule = $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
        
        // Vérifier l'unicité dans la table users et les tables spécifiques selon le rôle
        while ($this->matriculeExists($matricule, $roleId)) {
            $newNumber++;
            $matricule = $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
        }
        
        return $matricule;
    }
    
    /**
     * Vérifier si un matricule existe déjà
     */
    private function matriculeExists($matricule, $roleId)
    {
        // Vérifier dans la table users
        if (User::where('matricule', $matricule)->exists()) {
            return true;
        }
        
        // Vérifier dans les tables spécifiques selon le rôle
        switch ($roleId) {
            case 1: // Étudiant
                return Etudiant::where('matricule', $matricule)->exists();
            case 2: // Professeur
                return Professeur::where('matricule', $matricule)->exists();
            case 3: // Coordinateur
                return Coordinateur::where('matricule', $matricule)->exists();
            default:
                return false;
        }
    }
}