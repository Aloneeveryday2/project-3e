<?php

namespace App\Http\Controllers;

use App\Models\Coordinateur;
use App\Models\Etudiant;
use App\Models\Classe;
use App\Models\EmploiDuTemps;
use App\Models\Seance;
use App\Models\Presence;
use App\Models\Module;
use App\Models\Professeur;
use App\Models\Notification;
use App\Models\TypeNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class CoordinateurDashboardController extends Controller
{
    /**
     * Récupérer le coordinateur de l'utilisateur connecté avec vérification
     */
    private function getCoordinateur()
    {
        $user = Auth::user();
        
        if (!$user) {
            abort(401, 'Vous devez être connecté');
        }
        
        $coordinateur = $user->coordinateur;
        
        if (!$coordinateur) {
            abort(403, 'Accès non autorisé. Vous devez être un coordinateur pour accéder à cette page.');
        }
        
        return $coordinateur;
    }
    /**
     * Dashboard principal du coordinateur
     */
    public function dashboard()
    {
        $coordinateur = $this->getCoordinateur();

        // Statistiques générales
        $stats = $this->getCoordinateurStats($coordinateur);
        
        // Classes du coordinateur
        $classes = $coordinateur->classes()->with(['etudiants'])->get();
        
        // Notifications récentes
        $notifications = $this->getRecentNotifications($coordinateur);
        
        return view('coordinateurs.dashboard', compact('coordinateur', 'stats', 'classes', 'notifications'));
    }

    /**
     * Liste des étudiants du niveau du coordinateur
     */
    public function etudiants(Request $request)
    {
        $coordinateur = $this->getCoordinateur();
        $stats = $this->getCoordinateurStats($coordinateur);
        
        $actifs = Etudiant::whereHas('classe', function($q) use ($coordinateur) {
            $q->where('coordinateur_id', $coordinateur->coordinateur_id);
        })->where('statut', 'actif')->count();

        $inactifs = Etudiant::whereHas('classe', function($q) use ($coordinateur) {
            $q->where('coordinateur_id', $coordinateur->coordinateur_id); 
        })->where('statut', 'inactif')->count();

        // Récupérer les étudiants des classes du coordinateur
        $query = Etudiant::with(['user', 'classe'])
            ->whereHas('classe', function($q) use ($coordinateur) {
                $q->where('coordinateur_id', $coordinateur->coordinateur_id);
            });

        // Filtres
        if ($request->filled('classe_id')) {
            $query->where('classe_id', $request->classe_id);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhere('matricule', 'like', "%{$search}%");
            });
        }

        $etudiants = $query->paginate(20);
        $classes = $coordinateur->classes;
        
        return view('coordinateurs.etudiants', compact('etudiants', 'classes', 'coordinateur', 'stats', 'actifs', 'inactifs'));
    }

    /**
     * Gestion de l'emploi du temps
     */
    public function emploiDuTemps(Request $request)
    {
        $coordinateur = $this->getCoordinateur();

        $semaineDebut = Carbon::now()->startOfWeek();
        $semaineFin = Carbon::now()->endOfWeek();
        $semainePrecedente = Carbon::now()->subWeek();
        $semaineSuivante = Carbon::now()->addWeek();
        $creneauxHoraires = [
            '08:00' => '12:00',
            '13:30' => '16:00', 
        ];
        $classes = $coordinateur->classes;
        $selectedClasse = $request->classe_id ? $classes->find($request->classe_id) : $classes->first();
        
        if (!$selectedClasse) {
            return view('coordinateur.emploi-du-temps.index', compact('classes', 'coordinateur'))
                ->with('message', 'Aucune classe assignée');
        }

        // Récupérer l'emploi du temps de la semaine
        $dateDebut = $request->semaine ? Carbon::parse($request->semaine)->startOfWeek() : Carbon::now()->startOfWeek();
        $dateFin = $dateDebut->copy()->endOfWeek();

        $emploiDuTemps = EmploiDuTemps::with(['module', 'professeur.user', 'classe'])
            ->where('classe_id', $selectedClasse->classe_id)
            ->whereBetween('date_cours', [$dateDebut, $dateFin])
            ->orderBy('date_cours')
            ->orderBy('heure_debut')
            ->get();

        $modules = Module::all();
        $professeurs = Professeur::with('user')->get();
        
        return view('coordinateurs.emploi-du-temps', compact(
            'classes', 'selectedClasse', 'emploiDuTemps', 'modules', 'professeurs', 
            'coordinateur', 'dateDebut', 'dateFin', 'semaineDebut', 'semaineFin', 'semainePrecedente', 'semaineSuivante',
            'creneauxHoraires'
        ));
    }

    /**
     * Créer/Modifier un cours dans l'emploi du temps
     */
    public function storeEmploiDuTemps(Request $request)
    {
        // Rediriger vers la méthode createSeance qui gère déjà tout
        return $this->createSeance($request);
    }

    /**
     * Gestion des présences
     */
    public function presences(Request $request)
    {
        $coordinateur = $this->getCoordinateur();

        $classes = $coordinateur->classes;
        $selectedClasse = $request->classe_id ? $classes->find($request->classe_id) : $classes->first();
        
        if (!$selectedClasse) {
            return view('coordinateur.presences.index', compact('classes', 'coordinateur'))
                ->with('message', 'Aucune classe assignée');
        }

        // Récupérer les séances récentes
        $seances = Seance::with(['module', 'presences.etudiant.user'])
            ->where('classe_id', $selectedClasse->classe_id)
            ->orderBy('date', 'desc')
            ->orderBy('heure_debut', 'desc')
            ->paginate(10);

        // Récupérer la séance sélectionnée si un ID est fourni
        $seanceSelectionnee = null;
        $etudiants = collect();
        
        if ($request->seance_id) {
            $seanceSelectionnee = Seance::with(['module', 'classe', 'professeur.user'])
                ->where('seance_id', $request->seance_id)
                ->where('classe_id', $selectedClasse->classe_id)
                ->first();
                
            if ($seanceSelectionnee) {
                // Récupérer les étudiants de la classe
                $etudiants = $selectedClasse->etudiants()->with('user')->get();
            }
        }

        return view('coordinateurs.presences', compact('classes', 'selectedClasse', 'seances', 'coordinateur', 'seanceSelectionnee', 'etudiants'));
    }

    /**
     * Gestion des modules
     */
    public function modules(Request $request)
    {
        $coordinateur = $this->getCoordinateur();

        $modules = Module::orderBy('nom')->get();
        
        return view('coordinateurs.modules', compact('coordinateur', 'modules'));
    }

    /**
     * Créer un nouveau module
     */
    public function storeModule(Request $request)
    {
        $coordinateur = $this->getCoordinateur();

        $request->validate([
            'code' => 'required|string|max:10|unique:modules,code',
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        Module::create([
            'code' => strtoupper($request->code),
            'nom' => $request->nom,
            'description' => $request->description ?: null,
        ]);

        return back()->with('success', 'Module créé avec succès');
    }

    /**
     * Mettre à jour un module
     */
    public function updateModule(Request $request, Module $module)
    {
        $coordinateur = $this->getCoordinateur();

        $request->validate([
            'code' => 'required|string|max:10|unique:modules,code,' . $module->module_id . ',module_id',
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        $module->update([
            'code' => strtoupper($request->code),
            'nom' => $request->nom,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Module mis à jour avec succès');
    }

    /**
     * Supprimer un module
     */
    public function deleteModule(Module $module)
    {
        $coordinateur = $this->getCoordinateur();

        // Vérifier si le module est utilisé dans des séances
        if ($module->seances()->count() > 0) {
            return back()->with('error', 'Impossible de supprimer ce module car il est utilisé dans des séances');
        }

        $module->delete();
        
        return back()->with('success', 'Module supprimé avec succès');
    }

    /**
     * Créer une nouvelle séance et saisir les présences
     */
    public function createSeance(Request $request)
    {
        $coordinateur = $this->getCoordinateur();
        
        try {
            $request->validate([
                'classe_id' => 'required|exists:classes,classe_id',
                'module_id' => 'required|exists:modules,module_id',
                'professeur_id' => 'nullable|exists:professeurs,id',
                'date' => 'required|date',
                'heure_debut' => 'required',
                'heure_fin' => 'required|after:heure_debut',
                'type' => 'required|in:cours_en_presentiel,e-learning,workshop',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        // Vérifier que la classe appartient au coordinateur
        $classe = Classe::where('classe_id', $request->classe_id)
            ->where('coordinateur_id', $coordinateur->coordinateur_id)
            ->first();
            
        if (!$classe) {
            return back()->with('error', 'Vous n\'avez pas l\'autorisation de créer une séance pour cette classe');
        }

        $seanceData = [
            'classe_id' => $request->classe_id,
            'module_id' => $request->module_id,
            'professeur_id' => $request->professeur_id ?? null,
            'date' => $request->date,
            'heure_debut' => $request->heure_debut,
            'heure_fin' => $request->heure_fin,
            'type' => $request->type,
            'salle' => $request->salle,
            'statut' => 'programme',
        ];
        
        $seance = Seance::create($seanceData);

        // Créer aussi une entrée dans emploi_du_temps pour l'affichage
        // Seulement si un professeur est assigné (contrainte NOT NULL)
        if ($request->professeur_id) {
            EmploiDuTemps::create([
                'classe_id' => $request->classe_id,
                'module_id' => $request->module_id,
                'professeur_id' => $request->professeur_id,
                'jour' => \Carbon\Carbon::parse($request->date)->locale('fr')->dayName,
                'heure_debut' => $request->heure_debut,
                'heure_fin' => $request->heure_fin,
                'salle' => $request->salle,
                'statut' => 'programme',
                'date_cours' => $request->date,
            ]);
        }

        // Créer les présences pour tous les étudiants de la classe
        $etudiants = $classe->etudiants;
        foreach ($etudiants as $etudiant) {
            Presence::create([
                'seance_id' => $seance->seance_id,
                'etudiant_id' => $etudiant->etudiant_id,
                'statut' => 'absent', // Par défaut absent, sera modifié lors de la prise de présence
                'justifie' => false,
            ]);
        }

        return back()->with('success', 'Séance ajoutée avec succès à l\'emploi du temps');
    }

    /**
     * Saisir les présences pour une séance
     */
    public function editPresences($seanceId)
    {
        $coordinateur = $this->getCoordinateur();
        
        $seance = Seance::with(['classe', 'module', 'presences.etudiant.user'])
            ->findOrFail($seanceId);
            
        // Vérifier que la classe appartient au coordinateur
        if ($seance->classe->coordinateur_id !== $coordinateur->coordinateur_id) {
            return redirect()->route('coordinateur.presences')
                ->with('error', 'Vous n\'avez pas l\'autorisation de modifier ces présences');
        }

        return view('coordinateur.presences.edit', compact('seance', 'coordinateur'));
    }

    /**
     * Mettre à jour les présences
     */
    public function updatePresences(Request $request, $seanceId)
    {
        $coordinateur = $this->getCoordinateur();
        
        $seance = Seance::with('classe')->findOrFail($seanceId);
        
        // Vérifier que la classe appartient au coordinateur
        if ($seance->classe->coordinateur_id !== $coordinateur->coordinateur_id) {
            return back()->with('error', 'Vous n\'avez pas l\'autorisation de modifier ces présences');
        }

        $presences = $request->input('presences', []);
        
        foreach ($presences as $presenceId => $data) {
            $presence = Presence::find($presenceId);
            if ($presence && $presence->seance_id == $seanceId) {
                $presence->update([
                    'statut' => $data['statut'],
                    'heure_arrivee' => $data['heure_arrivee'] ?? null,
                    'remarques' => $data['remarques'] ?? null,
                ]);
            }
        }

        return back()->with('success', 'Présences mises à jour avec succès');
    }

    /**
     * Enregistrer les présences pour une séance (nouvelle méthode)
     */
    public function storePresences(Request $request)
    {
        $coordinateur = $this->getCoordinateur();
        
        $request->validate([
            'seance_id' => 'required|exists:seances,seance_id',
            'presences' => 'required|array',
            'presences.*' => 'required|in:present,retard,absent',
            'motifs' => 'nullable|array',
            'motifs.*' => 'nullable|string|max:255'
        ]);

        $seance = Seance::with('classe')->findOrFail($request->seance_id);
        
        // Vérifier que la classe appartient au coordinateur
        if ($seance->classe->coordinateur_id !== $coordinateur->coordinateur_id) {
            return back()->with('error', 'Vous n\'avez pas l\'autorisation de modifier ces présences');
        }

        $presences = $request->input('presences', []);
        $motifs = $request->input('motifs', []);
        
        foreach ($presences as $etudiantId => $statut) {
            // Vérifier que l'étudiant ID est valide
            if (!$etudiantId || $etudiantId == 0) {
                continue; // Ignorer les IDs invalides
            }
            
            $motif = $motifs[$etudiantId] ?? null;
            
            \App\Models\Presence::updateOrCreate(
                [
                    'seance_id' => $seance->seance_id,
                    'etudiant_id' => (int)$etudiantId
                ],
                [
                    'statut' => $statut,
                    'motif' => $motif
                ]
            );
        }

        return back()->with('success', 'Présences enregistrées avec succès');
    }

    /**
     * Statistiques et taux de présence
     */
    public function statistiques(Request $request)
    {
        $coordinateur = $this->getCoordinateur();

        $classes = $coordinateur->classes;
        $modules = Module::whereHas('emploiDuTemps.classe', function($query) use ($coordinateur) {
            $query->where('coordinateur_id', $coordinateur->coordinateur_id);
        })->distinct()->get();
        
        // Filtres
        $classeId = $request->get('classe_id');
        $moduleId = $request->get('module_id');
        $dateDebut = $request->get('date_debut', now()->startOfMonth()->format('Y-m-d'));
        $dateFin = $request->get('date_fin', now()->format('Y-m-d'));
        
        $selectedClasse = $classeId ? $classes->find($classeId) : null;
        
        // Statistiques globales
        $statistiquesGlobales = [
            'total_etudiants' => Etudiant::whereHas('classe', function($query) use ($coordinateur) {
                $query->where('coordinateur_id', $coordinateur->coordinateur_id);
            })->count(),
            'taux_presence_moyen' => 85.5, // TODO: Calculer le vrai taux
            'total_seances' => Seance::whereHas('classe', function($query) use ($coordinateur) {
                $query->where('coordinateur_id', $coordinateur->coordinateur_id);
            })->whereBetween('date', [$dateDebut, $dateFin])->count(),
            'etudiants_en_danger' => Etudiant::whereHas('classe', function($query) use ($coordinateur) {
                $query->where('coordinateur_id', $coordinateur->coordinateur_id);
            })->get()->filter(function($etudiant) {
                return $etudiant->getStatutEtudiant() === 'en_danger';
            })->count()
        ];
        
        // Statistiques par étudiant
        $statsEtudiants = [];
        if ($selectedClasse) {
            $etudiants = $selectedClasse->etudiants()->with(['user', 'presences'])->get();
            foreach ($etudiants as $etudiant) {
                $statsEtudiants[] = [
                    'etudiant' => $etudiant,
                    'taux_absence' => $etudiant->getTauxAbsence(),
                    'statut' => $etudiant->getStatutEtudiant(),
                ];
            }
        }
        
        // Statistiques par module
        $statsModules = $this->getStatsModules($coordinateur, $selectedClasse);
        
        return view('coordinateur.statistiques.index', compact(
            'classes', 'modules', 'selectedClasse', 'statsEtudiants', 'statsModules', 'coordinateur', 'statistiquesGlobales'
        ));
    }

    /**
     * Justification d'absences
     */
    public function justifications(Request $request)
    {
        $coordinateur = $this->getCoordinateur();

        // Récupérer les classes du coordinateur
        $classes = $coordinateur->classes;
        
        // Statistiques rapides
        $statistiques = [
            'en_attente' => Presence::where('statut', 'absent')
                ->where('justifie', false)
                ->whereHas('seance.classe', function($q) use ($coordinateur) {
                    $q->where('coordinateur_id', $coordinateur->coordinateur_id);
                })->count(),
            'acceptees' => Presence::where('statut', 'absent')
                ->where('justifie', true)
                ->whereHas('seance.classe', function($q) use ($coordinateur) {
                    $q->where('coordinateur_id', $coordinateur->coordinateur_id);
                })->count(),
            'refusees' => 0, // TODO: Ajouter un champ pour les justifications refusées
            'total' => Presence::where('statut', 'absent')
                ->whereHas('seance.classe', function($q) use ($coordinateur) {
                    $q->where('coordinateur_id', $coordinateur->coordinateur_id);
                })->count()
        ];

        // Récupérer les absences non justifiées des classes du coordinateur
        $query = Presence::with(['etudiant.user', 'seance.module', 'seance.classe'])
            ->where('statut', 'absent')
            ->where('justifie', false)
            ->whereHas('seance.classe', function($q) use ($coordinateur) {
                $q->where('coordinateur_id', $coordinateur->coordinateur_id);
            });

        if ($request->filled('classe_id')) {
            $query->whereHas('seance', function($q) use ($request) {
                $q->where('classe_id', $request->classe_id);
            });
        }

        $absences = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('coordinateur.justifications.index', compact('absences', 'classes', 'coordinateur', 'statistiques'));
    }

    /**
     * Justifier une absence
     */
    public function justifierAbsence(Request $request, $presenceId)
    {
        $coordinateur = $this->getCoordinateur();
        
        $request->validate([
            'motif' => 'required|string|max:500',
        ]);

        $presence = Presence::with('seance.classe')->findOrFail($presenceId);
        
        // Vérifier que la classe appartient au coordinateur
        if ($presence->seance->classe->coordinateur_id !== $coordinateur->coordinateur_id) {
            return back()->with('error', 'Vous n\'avez pas l\'autorisation de justifier cette absence');
        }

        $presence->update([
            'justifie' => true,
            'motif' => $request->motif,
        ]);

        return back()->with('success', 'Absence justifiée avec succès');
    }

    /**
     * Notifications
     */
    public function notifications(Request $request)
    {
        $coordinateur = $this->getCoordinateur();

        // Statistiques des notifications
        $statistiques = [
            'total' => Notification::whereHas('users', function($q) use ($coordinateur) {
                $q->whereHas('etudiant.classe', function($sq) use ($coordinateur) {
                    $sq->where('coordinateur_id', $coordinateur->coordinateur_id);
                });
            })->count(),
            'non_lues' => Notification::whereHas('users', function($q) use ($coordinateur) {
                $q->where('notification_users.lu', false)
                  ->whereHas('etudiant.classe', function($sq) use ($coordinateur) {
                    $sq->where('coordinateur_id', $coordinateur->coordinateur_id);
                });
            })->count(),
            'etudiants_droppes' => Etudiant::whereHas('classe', function($q) use ($coordinateur) {
                $q->where('coordinateur_id', $coordinateur->coordinateur_id);
            })->get()->filter(function($etudiant) {
                return in_array($etudiant->getStatutEtudiant(), ['en_danger', 'exclu']);
            })->count(),
            'aujourdhui' => Notification::whereDate('created_at', today())
                ->whereHas('users', function($q) use ($coordinateur) {
                    $q->whereHas('etudiant.classe', function($sq) use ($coordinateur) {
                        $sq->where('coordinateur_id', $coordinateur->coordinateur_id);
                    });
                })->count()
        ];
        
        // Récupérer les notifications avec filtres
        $notifications = Notification::with(['type', 'users'])
            ->whereHas('users', function($q) use ($coordinateur) {
                $q->whereHas('etudiant.classe', function($sq) use ($coordinateur) {
                    $sq->where('coordinateur_id', $coordinateur->coordinateur_id);
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('coordinateur.notifications.index', compact('coordinateur', 'statistiques', 'notifications'));
    }

    /**
     * Notifications pour étudiants "droppés"
     */
    public function notificationsDropped()
    {
        $coordinateur = $this->getCoordinateur();

        // Récupérer les étudiants en danger ou exclus
        $etudiantsEnDanger = Etudiant::with(['user', 'classe'])
            ->whereHas('classe', function($q) use ($coordinateur) {
                $q->where('coordinateur_id', $coordinateur->coordinateur_id);
            })
            ->get()
            ->filter(function($etudiant) {
                return in_array($etudiant->getStatutEtudiant(), ['en_danger', 'exclu']);
            });

        return view('coordinateur.notifications.dropped', compact('etudiantsEnDanger', 'coordinateur'));
    }

    /**
     * Envoyer une notification à un étudiant
     */
    public function envoyerNotification(Request $request)
    {
        $coordinateur = $this->getCoordinateur();
        
        $request->validate([
            'etudiant_id' => 'required|exists:etudiants,etudiant_id',
            'type' => 'required|in:Absence,Information générale',
            'titre' => 'required|string|max:255',
            'contenu' => 'required|string|max:1000',
        ]);

        $etudiant = Etudiant::with('classe')->findOrFail($request->etudiant_id);
        
        // Vérifier que l'étudiant appartient aux classes du coordinateur
        if ($etudiant->classe->coordinateur_id !== $coordinateur->coordinateur_id) {
            return back()->with('error', 'Vous n\'avez pas l\'autorisation d\'envoyer une notification à cet étudiant');
        }

        $typeNotification = TypeNotification::where('nom', $request->type)->first();
        
        $notification = Notification::create([
            'type_id' => $typeNotification->type_id,
            'titre' => $request->titre,
            'contenu' => $request->contenu,
        ]);

        // Associer la notification à l'étudiant
        $notification->users()->attach($etudiant->user_id, [
            'lu' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Notification envoyée avec succès');
    }

    /**
     * Marquer une notification comme lue
     */
    public function marquerNotificationLue($id)
    {
        $coordinateur = $this->getCoordinateur();
        
        $notification = Notification::findOrFail($id);
        $notification->users()->updateExistingPivot($coordinateur->user_id, ['lu' => true]);
        
        return response()->json(['success' => true]);
    }

    /**
     * Marquer toutes les notifications comme lues
     */
    public function marquerToutesLues()
    {
        $coordinateur = $this->getCoordinateur();
        
        Notification::whereHas('users', function($q) use ($coordinateur) {
            $q->where('notification_users.user_id', $coordinateur->user_id)
              ->where('notification_users.lu', false);
        })->get()->each(function($notification) use ($coordinateur) {
            $notification->users()->updateExistingPivot($coordinateur->user_id, ['lu' => true]);
        });
        
        return response()->json(['success' => true]);
    }

    /**
     * Supprimer une notification
     */
    public function supprimerNotification($id)
    {
        $coordinateur = $this->getCoordinateur();
        
        $notification = Notification::findOrFail($id);
        $notification->delete();
        
        return response()->json(['success' => true]);
    }

    /**
     * Compter les notifications non lues
     */
    public function countNotifications()
    {
        $coordinateur = $this->getCoordinateur();
        
        $count = Notification::whereHas('users', function($q) use ($coordinateur) {
            $q->where('notification_users.user_id', $coordinateur->user_id)
              ->where('notification_users.lu', false);
        })->count();
        
        return response()->json(['count' => $count]);
    }

    /**
     * Traiter une justification d'absence
     */
    public function traiterJustification(Request $request, $id)
    {
        $coordinateur = $this->getCoordinateur();
        
        $request->validate([
            'statut' => 'required|in:acceptee,refusee',
            'commentaire' => 'nullable|string'
        ]);

        $presence = Presence::with('seance.classe')->findOrFail($id);
        
        // Vérifier que la classe appartient au coordinateur
        if ($presence->seance->classe->coordinateur_id !== $coordinateur->coordinateur_id) {
            return response()->json(['success' => false, 'message' => 'Accès non autorisé'], 403);
        }
        
        $presence->update([
            'justifie' => $request->statut === 'acceptee',
            'commentaire_coordinateur' => $request->commentaire,
            'traitee_par' => $coordinateur->coordinateur_id,
            'traitee_le' => now()
        ]);

        return response()->json(['success' => true, 'message' => 'Justification traitée avec succès']);
    }

    /**
     * Méthodes privées pour les statistiques
     */
    private function getCoordinateurStats($coordinateur)
    {
        $totalEtudiants = Etudiant::whereHas('classe', function($q) use ($coordinateur) {
            $q->where('coordinateur_id', $coordinateur->coordinateur_id);
        })->count();

        $etudiantsExclus = Etudiant::whereHas('classe', function($q) use ($coordinateur) {
            $q->where('coordinateur_id', $coordinateur->coordinateur_id);
        })->get()->filter(function($etudiant) {
            return $etudiant->getStatutEtudiant() === 'exclu';
        })->count();

        $etudiantsEnDanger = Etudiant::whereHas('classe', function($q) use ($coordinateur) {
            $q->where('coordinateur_id', $coordinateur->coordinateur_id);
        })->get()->filter(function($etudiant) {
            return $etudiant->getStatutEtudiant() === 'en_danger';
        })->count();

        $absencesNonJustifiees = Presence::where('statut', 'absent')
            ->where('justifie', false)
            ->whereHas('seance.classe', function($q) use ($coordinateur) {
                $q->where('coordinateur_id', $coordinateur->coordinateur_id);
            })->count();

        return [
            'total_etudiants' => $totalEtudiants,
            'etudiants_exclus' => $etudiantsExclus,
            'etudiants_en_danger' => $etudiantsEnDanger,
            'absences_non_justifiees' => $absencesNonJustifiees,
        ];
    }

private function getRecentNotifications($coordinateur)
{
    return Notification::with('type')
        ->whereHas('users', function($q) use ($coordinateur) {
            $q->where('notification_users.user_id', $coordinateur->user_id);
        })
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get();
}


    private function getStatsModules($coordinateur, $classe = null)
    {
        $query = Seance::with(['module', 'presences'])
            ->whereHas('classe', function($q) use ($coordinateur) {
                $q->where('coordinateur_id', $coordinateur->coordinateur_id);
            });

        if ($classe) {
            $query->where('classe_id', $classe->classe_id);
        }

        $seances = $query->get();
        $statsModules = [];

        foreach ($seances->groupBy('module_id') as $moduleId => $seancesModule) {
            $module = $seancesModule->first()->module;
            $totalPresences = $seancesModule->sum(function($seance) {
                return $seance->presences->count();
            });
            $totalAbsences = $seancesModule->sum(function($seance) {
                return $seance->presences->where('statut', 'absent')->count();
            });
            
            $tauxPresence = $totalPresences > 0 ? (($totalPresences - $totalAbsences) / $totalPresences) * 100 : 0;
            
            $statsModules[] = [
                'module' => $module,
                'total_seances' => $seancesModule->count(),
                'taux_presence' => round($tauxPresence, 2),
            ];
        }

        return $statsModules;
    }
}