<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Professeur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ProfesseurController extends Controller
{
    public function professeurDashboard(Request $request){
        $user = Auth::user();
        $professeur = $user->professeur;
        
        if (!$professeur) {
            return redirect()->route('login')->with('error', 'Accès non autorisé');
        }
        
        // Récupérer les séances du professeur pour aujourd'hui (exclure les terminées)
        $seancesAujourdhui = $professeur->seances()
            ->with(['classe', 'module'])
            ->whereDate('date', today())
            ->where('statut', '!=', 'terminee')
            ->orderBy('heure_debut')
            ->get();
            
        // Récupérer les séances de demain (exclure les terminées)
        $seancesDemain = $professeur->seances()
            ->with(['classe', 'module'])
            ->whereDate('date', now()->addDay())
            ->where('statut', '!=', 'terminee')
            ->orderBy('heure_debut')
            ->get();
            
        // Récupérer les séances de la semaine
        $seancesSemaine = $professeur->seances()
            ->with(['classe', 'module'])
            ->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()])
            ->orderBy('date')
            ->orderBy('heure_debut')
            ->get();
            
        // Pour la navigation par dates - récupérer les séances d'une date spécifique si demandée (exclure les terminées)
        $dateSelectionnee = $request->get('date', null);
        $seancesDateSelectionnee = null;
        if ($dateSelectionnee) {
            $seancesDateSelectionnee = $professeur->seances()
                ->with(['classe', 'module'])
                ->whereDate('date', $dateSelectionnee)
                ->where('statut', '!=', 'terminee')
                ->orderBy('heure_debut')
                ->get();
        }
            
        // Statistiques
        $totalSeancesSemaine = $seancesSemaine->count();
        $seancesTerminees = $seancesSemaine->where('statut', 'terminee')->count();
        $prochainCours = $professeur->seances()
            ->with(['classe', 'module'])
            ->where('date', '>=', now())
            ->orderBy('date')
            ->orderBy('heure_debut')
            ->first();
            
        // Calcul des statistiques supplémentaires
        $classesEnseignees = $professeur->seances()
            ->with('classe')
            ->distinct('classe_id')
            ->count('classe_id');
            
        $totalEtudiants = $professeur->seances()
            ->with('classe.etudiants')
            ->get()
            ->pluck('classe')
            ->unique('id')
            ->sum(function($classe) {
                return $classe->etudiants ? $classe->etudiants->count() : 0;
            });
            
        // Calcul du taux de présence moyen (basé sur toutes les séances avec présences)
        $seancesAvecPresences = $professeur->seances()
            ->with('presences')
            ->whereHas('presences')
            ->get();
            
        $tauxPresence = 0;
        if ($seancesAvecPresences->count() > 0) {
            $totalPresences = $seancesAvecPresences->sum(function($seance) {
                return $seance->presences->where('statut', 'present')->count();
            });
            $totalAttendu = $seancesAvecPresences->sum(function($seance) {
                return $seance->presences->count();
            });
            $tauxPresence = $totalAttendu > 0 ? round(($totalPresences / $totalAttendu) * 100) : 0;
        }
        
        // Calculer les séances terminées
        $seancesTerminees = $professeur->seances()
            ->where('statut', 'terminee')
            ->count();
        
        return view('professeurs.dashboard', compact(
            'professeur',
            'seancesAujourdhui',
            'seancesDemain',
            'seancesSemaine', 
            'totalSeancesSemaine',
            'seancesTerminees',
            'prochainCours',
            'classesEnseignees',
            'totalEtudiants',
            'tauxPresence',
            'dateSelectionnee',
            'seancesDateSelectionnee'
        ));
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $professeurs = User::where('role_id', 2)->with('professeur')->get();
        $professeursActifs = $professeurs->where('statut', 'actif')->count();
        
        $totalProfesseurs = $professeurs->count();
        
        $totalMatieres = \App\Models\Module::count();
        
        $totalHeures = \App\Models\EmploiDuTemps::sum('duree') ?? 0;
        
        return view('admin.professeur.index', compact(
            'professeurs',
            'professeursActifs',
            'totalProfesseurs',
            'totalMatieres',
            'totalHeures'
        ));
    }

    /**
     * Afficher les séances du professeur
     */
    public function seances()
    {
        $professeur = Auth::user()->professeur;
        
        $seances = $professeur->seances()
            ->with(['classe', 'module'])
            ->orderBy('date', 'desc')
            ->paginate(15);
            
        return view('professeurs.seances', compact('seances', 'professeur'));
    }
    
    /**
     * Afficher la page de gestion des présences pour une séance
     */
    public function presences($seanceId)
    {
        $professeur = Auth::user()->professeur;
        $seance = $professeur->seances()
            ->with(['classe.etudiants.user', 'module', 'presences.etudiant'])
            ->findOrFail($seanceId);
            
        // Vérifier si la modification est encore possible (2 semaines max)
        $dateLimit = now()->subWeeks(2);
        $modificationPossible = $seance->date >= $dateLimit;
        
        return view('professeurs.presences', compact('seance', 'professeur', 'modificationPossible'));
    }
    
    /**
     * Enregistrer les présences pour une séance
     */
    public function storePresences(Request $request, $seanceId)
    {
        $professeur = Auth::user()->professeur;
        $seance = $professeur->seances()->findOrFail($seanceId);
        
        // Vérifier si la modification est encore possible
        $dateLimit = now()->subWeeks(2);
        if ($seance->date < $dateLimit) {
            return redirect()->back()->with('error', 'La modification des présences n\'est plus possible après 2 semaines.');
        }
        
        $presences = $request->input('presences', []);
        
        foreach ($presences as $etudiantId => $statut) {
            // Vérifier que l'étudiant ID est valide
            if (!$etudiantId || $etudiantId == 0) {
                continue; // Ignorer les IDs invalides
            }
            
            \App\Models\Presence::updateOrCreate(
                [
                    'seance_id' => $seance->seance_id,
                    'etudiant_id' => (int)$etudiantId
                ],
                [
                    'statut' => $statut
                ]
            );
        }
        
        return redirect()->back()->with('success', 'Présences enregistrées avec succès.');
    }
    
    /**
     * Mettre à jour une présence individuelle
     */
    public function updatePresence(Request $request, $seanceId, $presenceId)
    {
        $professeur = Auth::user()->professeur;
        $seance = $professeur->seances()->findOrFail($seanceId);
        
        // Vérifier si la modification est encore possible
        $dateLimit = now()->subWeeks(2);
        if ($seance->date < $dateLimit) {
            return response()->json(['error' => 'Modification non autorisée après 2 semaines'], 403);
        }
        
        $presence = \App\Models\Presence::where('seance_id', $seance->seance_id)
            ->where('presence_id', $presenceId)
            ->firstOrFail();
            
        $presence->update([
            'statut' => $request->input('statut')
        ]);
        
        return response()->json(['success' => true, 'message' => 'Présence mise à jour']);
    }
    
    /**
     * Afficher les statistiques de présence
     */
    public function statistiques()
    {
        $professeur = Auth::user()->professeur;
        
        // Statistiques générales
        $totalSeances = $professeur->seances()->count();
        $seancesAvecPresences = $professeur->seances()->whereHas('presences')->count();
        
        // Statistiques par classe
        $statistiquesClasses = $professeur->seances()
            ->with(['classe', 'presences'])
            ->get()
            ->groupBy('classe_id')
            ->map(function($seances) {
                $classe = $seances->first()->classe;
                $totalPresences = $seances->sum(function($seance) {
                    return $seance->presences->where('statut', 'present')->count();
                });
                $totalRetards = $seances->sum(function($seance) {
                    return $seance->presences->where('statut', 'retard')->count();
                });
                $totalAbsences = $seances->sum(function($seance) {
                    return $seance->presences->where('statut', 'absent')->count();
                });
                $totalEtudiants = $seances->sum(function($seance) {
                    return $seance->presences->count();
                });
                
                return [
                    'classe' => $classe,
                    'total_presences' => $totalPresences,
                    'total_retards' => $totalRetards,
                    'total_absences' => $totalAbsences,
                    'taux_presence' => $totalEtudiants > 0 ? round(($totalPresences / $totalEtudiants) * 100, 2) : 0
                ];
            });
            
        return view('professeurs.statistiques', compact('professeur', 'totalSeances', 'seancesAvecPresences', 'statistiquesClasses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.professeur.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'mot_de_passe' => 'required|min:6',
            'telephone' => 'required|string|max:20',
            'matricule' => 'required|string|max:50|unique:professeurs,matricule',
            'adresse' => 'nullable|string|max:255',
        ]);

        // Créer l'utilisateur
        $user = User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'mot_de_passe' => Hash::make($request->mot_de_passe),
            'telephone' => $request->telephone,
            'matricule' => $request->matricule,
            'adresse' => $request->adresse,
            'role_id' => 2 // Professeur
        ]);

        Professeur::create([
            'user_id' => $user->user_id,
            'matricule' => $request->matricule,
        ]);

        return redirect()->route('admin.professeur.index')->with('success', 'Professeur créé avec succès!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
       return view('admin.professeur.show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $professeur = Professeur::with('user')->findOrFail($id);
        
        return view('admin.professeur.edit', compact('professeur'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $professeur = Professeur::with('user')->findOrFail($id);
        
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $professeur->user_id . ',user_id',
            'mot_de_passe' => 'nullable|min:6',
            'telephone' => 'required|string|max:20',
            'matricule' => 'required|string|max:50|unique:professeurs,matricule,' . $id . ',professeur_id',
            'adresse' => 'nullable|string|max:255',
        ]);

        try {
            // Mise à jour des données utilisateur
            $userData = [
                'nom' => $request->nom,
                'prenom' => $request->prenom,
                'email' => $request->email,
                'telephone' => $request->telephone,
                'matricule' => $request->matricule,
                'adresse' => $request->adresse,
            ];
            
            // Mise à jour du mot de passe seulement s'il est fourni
            if ($request->filled('mot_de_passe')) {
                $userData['mot_de_passe'] = Hash::make($request->mot_de_passe);
            }
            
            $professeur->user->update($userData);
            
            // Mise à jour des données professeur
            $professeur->update([
                'matricule' => $request->matricule,
            ]);
            
            return redirect()->route('admin.professeur.show', $id)->with('success', 'Professeur modifié avec succès ✅');
            
        } catch (\Exception $e) {
            logger('Erreur lors de la modification du professeur: ' . $e->getMessage());
            
            return redirect()->back()->with('error', 'Erreur lors de la modification du professeur. Veuillez réessayer.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return view('admin.professeur.destroy');
    }
}
