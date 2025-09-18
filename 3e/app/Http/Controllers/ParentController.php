<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\ParentModel;

class ParentController extends Controller
{
    public function index()
    {
        $parents = ParentModel::with('etudiants')->get();
        $totalParents = $parents->count();
        $parentsActifs = $parents->count(); // Tous les parents sont considérés comme actifs
        
        return view('admin.parent.index', compact('parents', 'totalParents', 'parentsActifs'));
    }

    public function create()
    {
        $etudiants = \App\Models\Etudiant::with('user')->get();
        return view('admin.parent.create', compact('etudiants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:parents,email',
            'mot_de_passe' => 'required|min:6',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
            'etudiants' => 'nullable|array',
            'etudiants.*' => 'exists:etudiants,etudiant_id',
        ]);

        $parent = ParentModel::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'mot_de_passe' => Hash::make($request->mot_de_passe),
            'telephone' => $request->telephone,
            'adresse' => $request->adresse,
        ]);

        // Associer les étudiants sélectionnés au parent
        if ($request->has('etudiants') && is_array($request->etudiants)) {
            $parent->etudiants()->attach($request->etudiants);
        }

        $message = 'Parent créé avec succès!';
        if ($request->has('etudiants') && count($request->etudiants) > 0) {
            $nombreEtudiants = count($request->etudiants);
            $message .= " {$nombreEtudiants} étudiant(s) associé(s).";
        }

        return redirect()->route('admin.parent.index')->with('success', $message);
    }

    public function show(string $id)
    {
        $parent = ParentModel::with(['etudiants.user', 'etudiants.classe'])->findOrFail($id);
        return view('admin.parent.show', compact('parent'));
    }

    public function edit(string $id)
    {
        $parent = ParentModel::with('etudiants')->findOrFail($id);
        $etudiants = \App\Models\Etudiant::with('user')->get();
        return view('admin.parent.edit', compact('parent', 'etudiants'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:parents,email,' . $id . ',parent_id',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
            'etudiants' => 'nullable|array',
            'etudiants.*' => 'exists:etudiants,etudiant_id',
        ]);

        $parent = ParentModel::findOrFail($id);
        $parent->update([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'adresse' => $request->adresse,
        ]);

        // Synchroniser les associations d'étudiants
        if ($request->has('etudiants')) {
            $parent->etudiants()->sync($request->etudiants);
        } else {
            $parent->etudiants()->detach();
        }

        $message = 'Parent modifié avec succès!';
        if ($request->has('etudiants') && count($request->etudiants) > 0) {
            $nombreEtudiants = count($request->etudiants);
            $message .= " {$nombreEtudiants} étudiant(s) associé(s).";
        }

        return redirect()->route('admin.parent.show', $id)->with('success', $message);
    }

    public function destroy(string $id)
    {
        return view('admin.parent.destroy');
    }

    public function parentDashboard()
    {
        // Récupérer le parent connecté avec ses étudiants
        $user = Auth::user();
        $parent = $user->parent;

        if (!$parent) {
            return redirect()->route('login')->with('error', 'Accès non autorisé');
        }

        // Charger les relations nécessaires
        $parent->load(['etudiants.user', 'etudiants.classe', 'etudiants.presences.seance']);

        // Calculer les statistiques pour chaque étudiant
        $etudiants = $parent->etudiants->map(function($etudiant) {
            // Calculer les statistiques basées sur les 30 derniers jours
            $dateDebut = now()->subDays(30);
            
            // Récupérer toutes les présences des 30 derniers jours
            $presencesRecentes = $etudiant->presences()
                ->whereHas('seance', function($query) use ($dateDebut) {
                    $query->where('date', '>=', $dateDebut);
                })
                ->get();
            
            $totalCours = $presencesRecentes->count();
            $absences = $presencesRecentes->where('statut', 'absent')->count();
            $presents = $presencesRecentes->where('statut', 'present')->count();
            $retards = $presencesRecentes->where('statut', 'retard')->count();
            
            $tauxPresence = $totalCours > 0 ? round((($presents + $retards) / $totalCours) * 100, 1) : 0;

            // Compter les absences non justifiées
            $absencesNonJustifiees = $presencesRecentes
                ->where('statut', 'absent')
                ->where('justifie', false)
                ->count();

            // Compter les retards du mois actuel
            $retardsMois = $etudiant->presences()
                ->where('statut', 'retard')
                ->whereHas('seance', function($query) {
                    $query->whereMonth('date', now()->month)
                          ->whereYear('date', now()->year);
                })
                ->count();

            // Calculer la note d'assiduité (basée sur le taux de présence)
            $noteAssiduite = $this->calculerNoteAssiduite($tauxPresence);

            // Récupérer les absences récentes
            $absencesRecentes = $etudiant->presences()
                ->where('statut', 'absent')
                ->with('seance.module')
                ->orderBy('created_at', 'desc')
                ->limit(3)
                ->get();

            return [
                'etudiant' => $etudiant,
                'taux_presence' => $tauxPresence,
                'total_absences' => $absences,
                'absences_non_justifiees' => $absencesNonJustifiees,
                'retards' => $retardsMois,
                'note_assiduite' => $noteAssiduite,
                'absences_recentes' => $absencesRecentes
            ];
        });

        return view('parents.dashboard', compact('parent', 'etudiants'));
    }

    private function calculerNoteAssiduite($tauxPresence)
    {
        if ($tauxPresence >= 95) return ['note' => 'A+', 'valeur' => '19/20'];
        if ($tauxPresence >= 90) return ['note' => 'A', 'valeur' => '18/20'];
        if ($tauxPresence >= 85) return ['note' => 'B+', 'valeur' => '16.5/20'];
        if ($tauxPresence >= 80) return ['note' => 'B', 'valeur' => '15/20'];
        if ($tauxPresence >= 75) return ['note' => 'C+', 'valeur' => '13.5/20'];
        if ($tauxPresence >= 70) return ['note' => 'C', 'valeur' => '12/20'];
        if ($tauxPresence >= 65) return ['note' => 'D+', 'valeur' => '10.5/20'];
        if ($tauxPresence >= 60) return ['note' => 'D', 'valeur' => '9/20'];
        return ['note' => 'F', 'valeur' => '5/20'];
    }

    public function absences()
    {
        $user = Auth::user();
        
        // Vérifier que l'utilisateur a un profil parent
        if (!$user->parent) {
            return redirect()->back()->with('error', 'Profil parent non trouvé.');
        }
        
        // Charger les étudiants avec leurs relations
        $etudiants = $user->parent->etudiants()->with(['user', 'classe'])->get();
        
        return view('parents.absences', compact('etudiants', 'user'));
    }

    public function emploiDuTemps()
    {
        $user = Auth::user();
        
        // Vérifier que l'utilisateur a un profil parent
        if (!$user->parent) {
            return redirect()->back()->with('error', 'Profil parent non trouvé.');
        }
        
        // Charger les étudiants avec leurs relations
        $etudiants = $user->parent->etudiants()->with(['user', 'classe'])->get();
        
        return view('parents.emploi-du-temps', compact('etudiants', 'user'));   
    }

    public function assiduite()
    {
        $user = Auth::user();
        
        // Vérifier que l'utilisateur a un profil parent
        if (!$user->parent) {
            return redirect()->back()->with('error', 'Profil parent non trouvé.');
        }
        
        // Charger les étudiants avec leurs relations
        $etudiants = $user->parent->etudiants()->with(['user', 'classe'])->get();
        
        return view('parents.assiduite', compact('etudiants', 'user'));
    }
}
