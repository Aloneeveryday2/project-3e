<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Etudiant;
use App\Models\User;
use App\Models\Classe;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class EtudiantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $etudiants = Etudiant::with(['user', 'classe'])->get();
        
        // Statistiques pour le dashboard
        $totalEtudiants = $etudiants->count();
        $etudiantsActifs = $etudiants->where('statut', 'actif')->count();
        $nombreClasses = \App\Models\Classe::count();
        
        // Calcul du taux de présence moyen
        $tauxPresence = 0;
        if ($totalEtudiants > 0) {
            $totalTauxPresence = 0;
            foreach ($etudiants as $etudiant) {
                $totalTauxPresence += (100 - $etudiant->getTauxAbsence());
            }
            $tauxPresence = round($totalTauxPresence / $totalEtudiants, 1);
        }
        
        return view('admin.etudiants.index', compact(
            'etudiants',
            'totalEtudiants',
            'etudiantsActifs', 
            'nombreClasses',
            'tauxPresence'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.etudiants.create');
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
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
            'date_naissance' => 'required|date',
            'classe_id' => 'required|exists:classes,classe_id',
        ]);

        try {
            // Utiliser une transaction pour garantir la cohérence
            DB::beginTransaction();
            
            // Génération du matricule automatique avec vérification en temps réel
            $matriculeGenere = $this->generateMatricule();
            
            // Création de l'utilisateur
            $user = User::create([
                'nom' => $request->nom,
                'prenom' => $request->prenom,
                'email' => $request->email,
                'mot_de_passe' => Hash::make($request->mot_de_passe),
                'telephone' => $request->telephone,
                'matricule' => $matriculeGenere,
                'adresse' => $request->adresse,
                'role_id' => 1, // Étudiant
                'date_naissance' => $request->date_naissance,
            ]);

            // Création de l'étudiant lié à l'utilisateur
            Etudiant::create([
                'user_id' => $user->user_id,
                'matricule' => $matriculeGenere,
                'classe_id' => $request->classe_id,
            ]);

            // Valider la transaction
            DB::commit();
            
            return redirect()->back()->with('success', 'Étudiant créé avec succès ✅');
            
        } catch (\Exception $e) {
            // Annuler la transaction en cas d'erreur
            DB::rollback();
            
            // Log l'erreur pour le débogage
            logger('Erreur lors de la création de l\'étudiant: ' . $e->getMessage());
            
            return redirect()->back()->with('error', 'Erreur lors de la création de l\'étudiant. Veuillez réessayer.');
        }
    }

    private function generateMatricule()
    {
        $maxAttempts = 10;
        $attempts = 0;
        
        while ($attempts < $maxAttempts) {
            // Récupérer le dernier matricule utilisé dans les deux tables
            $lastUserMatricule = User::where('role_id', 1)
                ->where('matricule', 'LIKE', 'IF-00%')
                ->orderBy('matricule', 'desc')
                ->value('matricule');
                
            $lastEtudiantMatricule = Etudiant::where('matricule', 'LIKE', 'IF-00%')
                ->orderBy('matricule', 'desc')
                ->value('matricule');

            // Prendre le plus grand des deux
            $lastMatricule = null;
            if ($lastUserMatricule && $lastEtudiantMatricule) {
                $lastMatricule = max($lastUserMatricule, $lastEtudiantMatricule);
            } elseif ($lastUserMatricule) {
                $lastMatricule = $lastUserMatricule;
            } elseif ($lastEtudiantMatricule) {
                $lastMatricule = $lastEtudiantMatricule;
            }

            if ($lastMatricule) {
                // Extraire le numéro du dernier matricule
                $lastNumber = (int) substr($lastMatricule, 5);
                $nextNumber = $lastNumber + 1;
            } else {
                // Commencer à 50 si aucun matricule n'existe
                $nextNumber = 50;
            }

            // Vérifier que le numéro ne dépasse pas 100
            if ($nextNumber > 100) {
                throw new \Exception('Limite de matricules atteinte (IF-0050 à IF-0100)');
            }

            // Générer le matricule avec le format IF-00XX
            $matricule = 'IF-00' . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);

            // Vérifier l'unicité dans les deux tables
            if (!User::where('matricule', $matricule)->exists() && 
                !Etudiant::where('matricule', $matricule)->exists()) {
                return $matricule;
            }
            
            $attempts++;
        }

        throw new \Exception('Impossible de générer un matricule unique après ' . $maxAttempts . ' tentatives');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         return view('admin.etudiants.show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $etudiant = Etudiant::with(['user', 'classe'])->findOrFail($id);
        $classes = Classe::with('coordinateur.user')->get();
        
        return view('admin.etudiants.edit', compact('etudiant', 'classes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Etudiant::findOrFail($id)->user_id . ',user_id',
            'mot_de_passe' => 'nullable|min:6',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
            'date_naissance' => 'required|date',
            'classe_id' => 'required|exists:classes,classe_id',
        ]);

        try {
            DB::beginTransaction();
            
            $etudiant = Etudiant::with('user')->findOrFail($id);
            
            // Mise à jour des données utilisateur
            $userData = [
                'nom' => $request->nom,
                'prenom' => $request->prenom,
                'email' => $request->email,
                'telephone' => $request->telephone,
                'adresse' => $request->adresse,
                'date_naissance' => $request->date_naissance,
            ];
            
            // Mise à jour du mot de passe seulement s'il est fourni
            if ($request->filled('mot_de_passe')) {
                $userData['mot_de_passe'] = Hash::make($request->mot_de_passe);
            }
            
            $etudiant->user->update($userData);
            
            // Mise à jour de la classe de l'étudiant
            $etudiant->update([
                'classe_id' => $request->classe_id,
            ]);
            
            DB::commit();
            
            return redirect()->route('admin.etudiants.show', $id)->with('success', 'Étudiant modifié avec succès ✅');
            
        } catch (\Exception $e) {
            DB::rollback();
            logger('Erreur lors de la modification de l\'étudiant: ' . $e->getMessage());
            
            return redirect()->back()->with('error', 'Erreur lors de la modification de l\'étudiant. Veuillez réessayer.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return view('admin.etudiants.destroy');
    }

    public function dashboard()
    {
        return view('admin.etudiants.dashboard');
    }

    public function etudiantDashboard()
    {
        $user = Auth::user();
        $etudiant = $user->etudiant;
        
        if (!$etudiant) {
            abort(403, 'Accès non autorisé. Vous devez être un étudiant.');
        }
        
        // Calculer les statistiques de présence de l'étudiant
        $presences = \App\Models\Presence::where('etudiant_id', $etudiant->etudiant_id)->get();
        
        $totalPresences = $presences->count();
        $presentsCount = $presences->where('statut', 'present')->count();
        $absentsCount = $presences->where('statut', 'absent')->count();
        $retardsCount = $presences->where('statut', 'retard')->count();
        
        // Calculer le taux de présence
        $tauxPresence = $totalPresences > 0 ? round(($presentsCount / $totalPresences) * 100) : 0;
        
        // Calculer la note d'assiduité (sur 20)
        $noteAssiduite = $totalPresences > 0 ? round((($presentsCount + ($retardsCount * 0.5)) / $totalPresences) * 20, 1) : 20;
        
        // Absences et retards ce mois
        $debutMois = now()->startOfMonth();
        $finMois = now()->endOfMonth();
        
        $absencesCeMois = \App\Models\Presence::where('etudiant_id', $etudiant->etudiant_id)
            ->where('statut', 'absent')
            ->whereHas('seance', function($query) use ($debutMois, $finMois) {
                $query->whereBetween('date', [$debutMois, $finMois]);
            })
            ->count();
            
        $retardsCeMois = \App\Models\Presence::where('etudiant_id', $etudiant->etudiant_id)
            ->where('statut', 'retard')
            ->whereHas('seance', function($query) use ($debutMois, $finMois) {
                $query->whereBetween('date', [$debutMois, $finMois]);
            })
            ->count();
        
        // Récupérer les séances d'aujourd'hui pour l'étudiant
        $seancesAujourdhui = \App\Models\Seance::whereDate('date', today())
            ->whereHas('classe', function($query) use ($etudiant) {
                $query->where('classe_id', $etudiant->classe_id);
            })
            ->with(['module', 'professeur.user', 'presences' => function($query) use ($etudiant) {
                $query->where('etudiant_id', $etudiant->etudiant_id);
            }])
            ->orderBy('heure_debut')
            ->get();
        
        return view('etudiants.dashboard', compact(
            'tauxPresence',
            'noteAssiduite', 
            'absencesCeMois',
            'retardsCeMois',
            'seancesAujourdhui'
        ));
    }
    
    public function emploiDuTemps(Request $request)
    {
        $etudiant = Auth::user()->etudiant;
        
        // Déterminer la semaine à afficher (par défaut la semaine actuelle)
        $semaine = $request->get('semaine', now()->format('Y-m-d'));
        $startDate = \Carbon\Carbon::parse($semaine)->startOfWeek();
        $endDate = \Carbon\Carbon::parse($semaine)->endOfWeek();
        
        // Récupérer l'emploi du temps de l'étudiant pour la semaine
        $emploiDuTemps = \App\Models\EmploiDuTemps::with(['module', 'professeur.user'])
            ->where('classe_id', $etudiant->classe_id)
            ->whereBetween('date_cours', [$startDate, $endDate])
            ->orderBy('date_cours')
            ->orderBy('heure_debut')
            ->get();
        
        // Organiser les données par jour et créneau horaire
        $creneauxHoraires = [
            '08:00-10:00' => ['debut' => '08:00', 'fin' => '10:00'],
            '10:15-12:15' => ['debut' => '10:15', 'fin' => '12:15'],
            '13:30-15:30' => ['debut' => '13:30', 'fin' => '15:30'],
            '15:45-17:45' => ['debut' => '15:45', 'fin' => '17:45'],
        ];
        
        $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
        
        // Organiser l'emploi du temps par jour et créneau
        $emploiOrganise = [];
        foreach ($creneauxHoraires as $creneau => $heures) {
            $emploiOrganise[$creneau] = [];
            for ($i = 0; $i < 6; $i++) { // 6 jours (Lundi à Samedi)
                $dateJour = $startDate->copy()->addDays($i);
                $seance = $emploiDuTemps->where('date_cours', $dateJour->toDateString())
                    ->filter(function($item) use ($heures) {
                        $heureDebut = \Carbon\Carbon::parse($item->heure_debut)->format('H:i');
                        return $heureDebut >= $heures['debut'] && $heureDebut < $heures['fin'];
                    })
                    ->first();
                $emploiOrganise[$creneau][$i] = $seance;
            }
        }
        
        return view('etudiants.emploi-du-temps', compact(
            'emploiOrganise',
            'creneauxHoraires',
            'jours',
            'startDate',
            'endDate',
            'semaine'
        ));
    }
    
    public function absences()
    {
        $etudiant = Auth::user()->etudiant;
        
        // Récupérer toutes les absences de l'étudiant
        $absences = \App\Models\Presence::where('etudiant_id', $etudiant->etudiant_id)
            ->where('statut', 'absent')
            ->with(['seance.module', 'seance.professeur'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Calculer les statistiques
        $totalAbsences = $absences->count();
        $absencesJustifiees = $absences->where('justifiee', true)->count();
        $absencesNonJustifiees = $totalAbsences - $absencesJustifiees;
        $tauxPresence = 100 - $etudiant->getTauxAbsence();
        
        // Récupérer tous les modules pour les filtres
        $modules = \App\Models\Module::all();
        
        return view('etudiants.absences', compact(
            'absences',
            'totalAbsences',
            'absencesJustifiees',
            'absencesNonJustifiees',
            'tauxPresence',
            'modules'
        ));
    }
    
    public function assiduite()
    {
        $etudiant = Auth::user()->etudiant;
        
        // Récupérer toutes les présences de l'étudiant
        $presences = \App\Models\Presence::where('etudiant_id', $etudiant->etudiant_id)
            ->with(['seance.module', 'seance.professeur.user'])
            ->get();
        
        // Calculer les statistiques globales
        $totalPresences = $presences->count();
        $presentsCount = $presences->where('statut', 'present')->count();
        $absentsCount = $presences->where('statut', 'absent')->count();
        $retardsCount = $presences->where('statut', 'retard')->count();
        
        $tauxPresence = $totalPresences > 0 ? round(($presentsCount / $totalPresences) * 100, 1) : 0;
        $noteAssiduite = $totalPresences > 0 ? round((($presentsCount + ($retardsCount * 0.5)) / $totalPresences) * 20, 1) : 20;
        
        // Calculer les statistiques par module
        $statistiquesParModule = [];
        $modules = $presences->groupBy('seance.module.module_id');
        
        foreach ($modules as $moduleId => $presencesModule) {
            $module = $presencesModule->first()->seance->module;
            $totalModule = $presencesModule->count();
            $presentsModule = $presencesModule->where('statut', 'present')->count();
            $absentsModule = $presencesModule->where('statut', 'absent')->count();
            $retardsModule = $presencesModule->where('statut', 'retard')->count();
            
            $tauxModule = $totalModule > 0 ? round(($presentsModule / $totalModule) * 100, 1) : 0;
            $noteModule = $totalModule > 0 ? round((($presentsModule + ($retardsModule * 0.5)) / $totalModule) * 20, 1) : 20;
            
            // Déterminer la note lettre
            $noteLetter = 'F';
            if ($tauxModule >= 95) $noteLetter = 'A';
            elseif ($tauxModule >= 90) $noteLetter = 'A-';
            elseif ($tauxModule >= 85) $noteLetter = 'B+';
            elseif ($tauxModule >= 80) $noteLetter = 'B';
            elseif ($tauxModule >= 75) $noteLetter = 'B-';
            elseif ($tauxModule >= 70) $noteLetter = 'C+';
            elseif ($tauxModule >= 65) $noteLetter = 'C';
            elseif ($tauxModule >= 60) $noteLetter = 'C-';
            elseif ($tauxModule >= 55) $noteLetter = 'D';
            
            $statistiquesParModule[] = [
                'module' => $module,
                'total' => $totalModule,
                'presents' => $presentsModule,
                'absents' => $absentsModule,
                'retards' => $retardsModule,
                'taux' => $tauxModule,
                'note' => $noteModule,
                'note_letter' => $noteLetter
            ];
        }
        
        // Déterminer la note globale lettre
        $noteGlobaleLetter = 'F';
        if ($tauxPresence >= 95) $noteGlobaleLetter = 'A';
        elseif ($tauxPresence >= 90) $noteGlobaleLetter = 'A-';
        elseif ($tauxPresence >= 85) $noteGlobaleLetter = 'B+';
        elseif ($tauxPresence >= 80) $noteGlobaleLetter = 'B';
        elseif ($tauxPresence >= 75) $noteGlobaleLetter = 'B-';
        elseif ($tauxPresence >= 70) $noteGlobaleLetter = 'C+';
        elseif ($tauxPresence >= 65) $noteGlobaleLetter = 'C';
        elseif ($tauxPresence >= 60) $noteGlobaleLetter = 'C-';
        elseif ($tauxPresence >= 55) $noteGlobaleLetter = 'D';
        
        // Calculer les absences justifiées
        $absencesJustifiees = $presences->where('statut', 'absent')->where('justifiee', true)->count();
        
        // Déterminer l'appréciation globale
        $appreciationGlobale = 'Non évalué';
        if ($tauxPresence >= 95) $appreciationGlobale = 'Excellent';
        elseif ($tauxPresence >= 90) $appreciationGlobale = 'Très bien';
        elseif ($tauxPresence >= 80) $appreciationGlobale = 'Bien';
        elseif ($tauxPresence >= 70) $appreciationGlobale = 'Assez bien';
        elseif ($tauxPresence >= 60) $appreciationGlobale = 'Passable';
        else $appreciationGlobale = 'Insuffisant';
        
        return view('etudiants.assiduite', compact(
            'totalPresences',
            'presentsCount',
            'absentsCount',
            'retardsCount',
            'tauxPresence',
            'noteAssiduite',
            'noteGlobaleLetter',
            'absencesJustifiees',
            'statistiquesParModule',
            'appreciationGlobale'
        ));
    }
}
