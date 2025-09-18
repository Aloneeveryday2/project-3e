<?php

namespace App\Http\Controllers\Api;

use App\Models\Professeur;
use App\Models\User;
use App\Models\Seance;
use App\Models\Module;
use App\Models\Presence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class ProfesseurController extends BaseApiController
{
    /**
     * Liste des professeurs avec filtres
     */
    public function index(Request $request)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) {
            return $authCheck;
        }

        try {
            $query = Professeur::with(['user', 'modules']);

            // Filtres
            if ($request->has('specialite')) {
                $query->where('specialite', 'like', "%{$request->specialite}%");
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
            $professeurs = $query->paginate($perPage);

            return $this->successResponse($professeurs, 'Liste des professeurs');
            
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de la récupération des professeurs', 500);
        }
    }

    /**
     * Créer un nouveau professeur
     */
    public function store(Request $request)
    {
        $roleCheck = $this->checkRole(1); // Admin seulement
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
                'matricule' => 'required|string|max:50|unique:professeurs,matricule',
                'adresse' => 'nullable|string|max:255',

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
                'role_id' => 2 // Professeur
            ]);

            // Créer le professeur
            $professeur = Professeur::create([
                'user_id' => $user->user_id,
                'matricule' => $request->matricule,
            ]);

            $professeur->load(['user']);

            return $this->successResponse($professeur, 'Professeur créé avec succès', 201);
            
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de la création du professeur', 500);
        }
    }

    /**
     * Afficher un professeur spécifique
     */
    public function show($id)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) {
            return $authCheck;
        }

        try {
            $professeur = Professeur::with(['user', 'modules', 'seances.classe'])->find($id);
            
            if (!$professeur) {
                return $this->errorResponse('Professeur non trouvé', 404);
            }

            // Calculer les statistiques
            $totalSeances = $professeur->seances->count();
            $seancesCeMois = $professeur->seances->where('date_seance', '>=', Carbon::now()->startOfMonth())->count();
            $totalModules = $professeur->modules->count();
            
            // Calculer le taux de présence moyen des étudiants dans ses cours
            $totalPresences = 0;
            $totalPresents = 0;
            
            foreach ($professeur->seances as $seance) {
                $presences = Presence::where('seance_id', $seance->seance_id)->get();
                $totalPresences += $presences->count();
                $totalPresents += $presences->where('statut', 'present')->count();
            }
            
            $tauxPresenceMoyen = $totalPresences > 0 ? round(($totalPresents / $totalPresences) * 100, 2) : 0;

            $professeur->statistiques = [
                'total_seances' => $totalSeances,
                'seances_ce_mois' => $seancesCeMois,
                'total_modules' => $totalModules,
                'taux_presence_moyen_etudiants' => $tauxPresenceMoyen
            ];

            return $this->successResponse($professeur, 'Détails du professeur');
            
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de la récupération du professeur', 500);
        }
    }

    /**
     * Mettre à jour un professeur
     */
    public function update(Request $request, $id)
    {
        $roleCheck = $this->checkRole(1); // Admin seulement
        if ($roleCheck) {
            return $roleCheck;
        }

        try {
            $professeur = Professeur::with('user')->find($id);
            
            if (!$professeur) {
                return $this->errorResponse('Professeur non trouvé', 404);
            }

            $validator = Validator::make($request->all(), [
                'nom' => 'required|string|max:255',
                'prenom' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $professeur->user->user_id . ',user_id',
                'mot_de_passe' => 'nullable|min:6',
                'telephone' => 'required|string|max:20',
                'adresse' => 'nullable|string|max:255',
                'specialite' => 'nullable|string|max:255',
                'grade' => 'nullable|string|max:255',
                'salaire' => 'nullable|numeric|min:0',
                'statut' => 'nullable|in:actif,inactif',
            ]);

            if ($validator->fails()) {
                return $this->errorResponse('Données invalides', 422, $validator->errors());
            }

            // Mettre à jour l'utilisateur
            $userData = $request->only(['nom', 'prenom', 'email', 'telephone', 'adresse']);
            if ($request->filled('mot_de_passe')) {
                $userData['mot_de_passe'] = Hash::make($request->mot_de_passe);
            }
            if (!empty($userData)) {
                $professeur->user->update($userData);
            }

            // Mettre à jour le professeur
            $professeurData = $request->only(['specialite', 'grade', 'salaire', 'statut']);
            if (!empty($professeurData)) {
                $professeur->update($professeurData);
            }

            $professeur->load(['user']);

            return $this->successResponse($professeur, 'Professeur mis à jour avec succès');
            
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de la mise à jour du professeur', 500);
        }
    }

    /**
     * Supprimer un professeur
     */
    public function destroy($id)
    {
        $roleCheck = $this->checkRole(1); // Admin seulement
        if ($roleCheck) {
            return $roleCheck;
        }

        try {
            $professeur = Professeur::with('user')->find($id);
            
            if (!$professeur) {
                return $this->errorResponse('Professeur non trouvé', 404);
            }

            // Vérifier s'il a des séances en cours
            $seancesEnCours = Seance::where('professeur_id', $id)
                                   ->where('date_seance', '>=', now())
                                   ->count();
            
            if ($seancesEnCours > 0) {
                return $this->errorResponse('Impossible de supprimer: le professeur a des séances programmées', 400);
            }

            // Supprimer l'utilisateur (cascade supprimera le professeur)
            $professeur->user->delete();

            return $this->successResponse(null, 'Professeur supprimé avec succès');
            
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de la suppression du professeur', 500);
        }
    }

    /**
     * Obtenir les séances d'un professeur
     */
    public function seances($id, Request $request)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) {
            return $authCheck;
        }

        try {
            $professeur = Professeur::find($id);
            
            if (!$professeur) {
                return $this->errorResponse('Professeur non trouvé', 404);
            }

            $query = Seance::where('professeur_id', $id)
                          ->with(['module', 'classe', 'presences.etudiant.user']);

            // Filtres par date
            if ($request->has('date_debut')) {
                $query->where('date_seance', '>=', $request->date_debut);
            }

            if ($request->has('date_fin')) {
                $query->where('date_seance', '<=', $request->date_fin);
            }

            // Filtre par statut
            if ($request->has('statut')) {
                $query->where('statut', $request->statut);
            }

            $seances = $query->orderBy('date_seance', 'desc')->get();

            return $this->successResponse([
                'professeur' => $professeur,
                'seances' => $seances
            ], 'Séances du professeur');
            
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de la récupération des séances', 500);
        }
    }

    /**
     * Obtenir le profil du professeur connecté
     */
    public function monProfil(Request $request)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) {
            return $authCheck;
        }

        try {
            $user = $this->getAuthenticatedUser();
            
            if ($user->role_id !== 2) { // Pas un professeur
                return $this->errorResponse('Accès réservé aux professeurs', 403);
            }

            $professeur = Professeur::with(['user', 'modules', 'seances.classe'])
                                   ->where('user_id', $user->user_id)
                                   ->first();

            if (!$professeur) {
                return $this->errorResponse('Profil professeur non trouvé', 404);
            }

            // Calculer les statistiques
            $totalSeances = $professeur->seances->count();
            $seancesCeMois = $professeur->seances->where('date_seance', '>=', Carbon::now()->startOfMonth())->count();
            $totalModules = $professeur->modules->count();
            
            // Prochaines séances
            $prochainesSeances = Seance::where('professeur_id', $professeur->professeur_id)
                                      ->where('date_seance', '>=', now())
                                      ->with(['module', 'classe'])
                                      ->orderBy('date_seance', 'asc')
                                      ->limit(5)
                                      ->get();

            $professeur->statistiques = [
                'total_seances' => $totalSeances,
                'seances_ce_mois' => $seancesCeMois,
                'total_modules' => $totalModules,
                'prochaines_seances' => $prochainesSeances
            ];

            return $this->successResponse($professeur, 'Mon profil professeur');
            
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de la récupération du profil', 500);
        }
    }

    /**
     * Obtenir les statistiques des professeurs
     */
    public function statistiques(Request $request)
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) {
            return $authCheck;
        }

        try {
            $totalProfesseurs = Professeur::count();
            $professeursActifs = Professeur::where('statut', 'actif')->count();
            $professeursInactifs = Professeur::where('statut', 'inactif')->count();
            
            $totalModules = Module::count();
            $totalSeances = Seance::count();
            $seancesCeMois = Seance::where('date_seance', '>=', Carbon::now()->startOfMonth())->count();

            // Répartition par spécialité
            $repartitionParSpecialite = Professeur::selectRaw('specialite, count(*) as nombre_professeurs')
                                                  ->groupBy('specialite')
                                                  ->get()
                                                  ->map(function($item) {
                                                      return [
                                                          'specialite' => $item->specialite,
                                                          'nombre_professeurs' => $item->nombre_professeurs
                                                      ];
                                                  });

            return $this->successResponse([
                'total_professeurs' => $totalProfesseurs,
                'professeurs_actifs' => $professeursActifs,
                'professeurs_inactifs' => $professeursInactifs,
                'total_modules' => $totalModules,
                'total_seances' => $totalSeances,
                'seances_ce_mois' => $seancesCeMois,
                'repartition_par_specialite' => $repartitionParSpecialite
            ], 'Statistiques des professeurs');
            
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de la récupération des statistiques', 500);
        }
    }

    /**
     * Générer un matricule unique pour un professeur
     */
    private function generateMatricule()
    {
        $year = date('Y');
        $prefix = 'PROF' . $year;
        
        $lastProfesseur = User::where('matricule', 'like', $prefix . '%')
                             ->where('role_id', 2)
                             ->orderBy('matricule', 'desc')
                             ->first();
        
        if ($lastProfesseur) {
            $lastNumber = (int) substr($lastProfesseur->matricule, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        $matricule = $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
        
        // Vérifier l'unicité dans les deux tables
        while (User::where('matricule', $matricule)->exists() || 
               Professeur::where('matricule', $matricule)->exists()) {
            $newNumber++;
            $matricule = $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
        }
        
        return $matricule;
    }
}