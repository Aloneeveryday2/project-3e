<?php

namespace App\Http\Controllers\Api;

use App\Models\Etudiant;
use App\Models\User;
use App\Models\Classe;
use App\Models\Presence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class EtudiantController extends BaseApiController
{
    /**
     * Liste des étudiants avec filtres
     */
    public function index(Request $request)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) {
            return $authCheck;
        }

        try {
            $query = Etudiant::with(['user', 'classe']);

            // Filtres
            if ($request->has('classe_id')) {
                $query->where('classe_id', $request->classe_id);
            }

            if ($request->has('statut')) {
                $query->where('statut', $request->statut);
            }

            if ($request->has('search')) {
                $search = $request->search;
                $query->whereHas('user', function($q) use ($search) {
                    $q->where('nom', 'like', "%{$search}%")
                      ->orWhere('prenom', 'like', "%{$search}%")
                      ->orWhere('matricule', 'like', "%{$search}%");
                });
            }

            $perPage = $request->get('per_page', 15);
            $etudiants = $query->paginate($perPage);

            return $this->successResponse($etudiants, 'Liste des étudiants');
            
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de la récupération des étudiants', 500);
        }
    }

    /**
     * Créer un nouvel étudiant
     */
    public function store(Request $request)
    {
        $roleCheck = $this->checkRole(5); // Admin seulement
        if ($roleCheck) {
            return $roleCheck;
        }

        try {
            $validator = Validator::make($request->all(), [
                'nom' => 'required|string|max:255',
                'prenom' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'mot_de_passe' => 'required|min:6',
                'telephone' => 'required|string|max:20',
                'adresse' => 'nullable|string|max:255',
                'date_naissance' => 'nullable|date',
                'classe_id' => 'required|exists:classes,classe_id',
            ]);

            if ($validator->fails()) {
                return $this->errorResponse('Données invalides', 422, $validator->errors());
            }

            // Générer matricule
            $matricule = $this->generateMatricule();

            // Créer l'utilisateur
            $user = User::create([
                'nom' => $request->nom,
                'prenom' => $request->prenom,
                'email' => $request->email,
                'mot_de_passe' => Hash::make($request->mot_de_passe),
                'telephone' => $request->telephone,
                'matricule' => $matricule,
                'adresse' => $request->adresse,
                'date_naissance' => $request->date_naissance,
                'role_id' => 1 // Étudiant
            ]);

            // Créer l'étudiant
            $etudiant = Etudiant::create([
                'user_id' => $user->user_id,
                'matricule' => $matricule,
                'classe_id' => $request->classe_id,
                'statut' => 'actif',
            ]);

            $etudiant->load(['user', 'classe']);

            return $this->successResponse($etudiant, 'Étudiant créé avec succès', 201);
            
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de la création de l\'étudiant', 500);
        }
    }

    /**
     * Afficher un étudiant spécifique
     */
    public function show($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) {
            return $authCheck;
        }

        try {
            $etudiant = Etudiant::with(['user', 'classe', 'presences.seance'])->find($id);
            
            if (!$etudiant) {
                return $this->errorResponse('Étudiant non trouvé', 404);
            }

            // Calculer les statistiques
            $totalPresences = $etudiant->presences->count();
            $presentsCount = $etudiant->presences->where('statut', 'present')->count();
            $tauxPresence = $totalPresences > 0 ? round(($presentsCount / $totalPresences) * 100, 2) : 0;
            
            $presencesCeMois = $etudiant->presences->where('created_at', '>=', Carbon::now()->startOfMonth())->count();

            $etudiant->statistiques = [
                'total_presences' => $totalPresences,
                'presences_ce_mois' => $presencesCeMois,
                'taux_presence' => $tauxPresence
            ];

            return $this->successResponse($etudiant, 'Détails de l\'étudiant');
            
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de la récupération de l\'étudiant', 500);
        }
    }

    /**
     * Mettre à jour un étudiant
     */
    public function update(Request $request, $id)
    {
        $roleCheck = $this->checkRole(5); // Admin seulement
        if ($roleCheck) {
            return $roleCheck;
        }

        try {
            $etudiant = Etudiant::with('user')->find($id);
            
            if (!$etudiant) {
                return $this->errorResponse('Étudiant non trouvé', 404);
            }

            $validator = Validator::make($request->all(), [
                'nom' => 'required|string|max:255',
                'prenom' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $etudiant->user->user_id . ',user_id',
                'mot_de_passe' => 'nullable|min:6',
                'telephone' => 'required|string|max:20',
                'adresse' => 'nullable|string|max:255',
                'date_naissance' => 'nullable|date',
                'classe_id' => 'required|exists:classes,classe_id',
                'statut' => 'nullable|in:actif,inactif',
            ]);

            if ($validator->fails()) {
                return $this->errorResponse('Données invalides', 422, $validator->errors());
            }

            // Mettre à jour l'utilisateur
            $userData = $request->only(['nom', 'prenom', 'email', 'telephone', 'adresse', 'date_naissance']);
            if ($request->filled('mot_de_passe')) {
                $userData['mot_de_passe'] = Hash::make($request->mot_de_passe);
            }
            if (!empty($userData)) {
                $etudiant->user->update($userData);
            }

            // Mettre à jour l'étudiant
            $etudiantData = $request->only(['classe_id', 'statut']);
            if (!empty($etudiantData)) {
                $etudiant->update($etudiantData);
            }

            $etudiant->load(['user', 'classe']);

            return $this->successResponse($etudiant, 'Étudiant mis à jour avec succès');
            
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de la mise à jour de l\'étudiant', 500);
        }
    }

    /**
     * Supprimer un étudiant
     */
    public function destroy($id)
    {
        $roleCheck = $this->checkRole(5); // Admin seulement
        if ($roleCheck) {
            return $roleCheck;
        }

        try {
            $etudiant = Etudiant::with('user')->find($id);
            
            if (!$etudiant) {
                return $this->errorResponse('Étudiant non trouvé', 404);
            }

            // Supprimer l'utilisateur (cascade supprimera l'étudiant)
            $etudiant->user->delete();

            return $this->successResponse(null, 'Étudiant supprimé avec succès');
            
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de la suppression de l\'étudiant', 500);
        }
    }

    /**
     * Obtenir le profil de l'étudiant connecté
     */
    public function monProfil(Request $request)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) {
            return $authCheck;
        }

        try {
            $user = $this->getAuthenticatedUser();
            
            if ($user->role_id !== 1) { // Pas un étudiant
                return $this->errorResponse('Accès réservé aux étudiants', 403);
            }

            $etudiant = Etudiant::with(['user', 'classe', 'presences.seance'])
                               ->where('user_id', $user->user_id)
                               ->first();

            if (!$etudiant) {
                return $this->errorResponse('Profil étudiant non trouvé', 404);
            }

            // Calculer les statistiques
            $totalPresences = $etudiant->presences->count();
            $presentsCount = $etudiant->presences->where('statut', 'present')->count();
            $tauxPresence = $totalPresences > 0 ? round(($presentsCount / $totalPresences) * 100, 2) : 0;
            
            $presencesCeMois = $etudiant->presences->where('created_at', '>=', Carbon::now()->startOfMonth())->count();

            $etudiant->statistiques = [
                'total_presences' => $totalPresences,
                'presences_ce_mois' => $presencesCeMois,
                'taux_presence' => $tauxPresence
            ];

            return $this->successResponse($etudiant, 'Mon profil étudiant');
            
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de la récupération du profil', 500);
        }
    }

    /**
     * Obtenir les statistiques des étudiants
     */
    public function statistiques(Request $request)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) {
            return $authCheck;
        }

        try {
            $totalEtudiants = Etudiant::count();
            $etudiantsActifs = Etudiant::where('statut', 'actif')->count();
            $etudiantsInactifs = Etudiant::where('statut', 'inactif')->count();
            
            $totalClasses = Classe::count();
            $totalPresences = Presence::count();
            $presencesCeMois = Presence::where('created_at', '>=', Carbon::now()->startOfMonth())->count();

            // Répartition par classe
            $repartitionParClasse = Etudiant::selectRaw('classe_id, count(*) as nombre_etudiants')
                                           ->with('classe')
                                           ->groupBy('classe_id')
                                           ->get()
                                           ->map(function($item) {
                                               return [
                                                   'classe' => $item->classe->nom ?? 'Non définie',
                                                   'nombre_etudiants' => $item->nombre_etudiants
                                               ];
                                           });

            return $this->successResponse([
                'total_etudiants' => $totalEtudiants,
                'etudiants_actifs' => $etudiantsActifs,
                'etudiants_inactifs' => $etudiantsInactifs,
                'total_classes' => $totalClasses,
                'total_presences' => $totalPresences,
                'presences_ce_mois' => $presencesCeMois,
                'repartition_par_classe' => $repartitionParClasse
            ], 'Statistiques des étudiants');
            
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de la récupération des statistiques', 500);
        }
    }

    /**
     * Générer un matricule unique pour un étudiant
     */
    private function generateMatricule()
    {
        $year = date('Y');
        $prefix = 'ETU' . $year;
        
        $lastEtudiant = User::where('matricule', 'like', $prefix . '%')
                           ->where('role_id', 1)
                           ->orderBy('matricule', 'desc')
                           ->first();
        
        if ($lastEtudiant) {
            $lastNumber = (int) substr($lastEtudiant->matricule, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        $matricule = $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
        
        // Vérifier l'unicité dans les deux tables
        while (User::where('matricule', $matricule)->exists() || 
               Etudiant::where('matricule', $matricule)->exists()) {
            $newNumber++;
            $matricule = $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
        }
        
        return $matricule;
    }
}