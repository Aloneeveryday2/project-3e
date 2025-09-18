<?php

namespace App\Http\Controllers;

use App\Models\Presence;
use App\Models\Seance;
use App\Models\Etudiant;
use App\Models\Classe;
use App\Models\EmploiDuTemps;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Carbon\Carbon;

class PresenceController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     * Affiche la liste des présences selon le rôle
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Presence::with(['etudiant.user', 'seance.emploiDuTemps.classe', 'seance.emploiDuTemps.module']);
        
        // Filtrage selon le rôle
        if ($user->role->nom === 'professeur') {
            $professeur = $user->professeur;
            $query->whereHas('seance.emploiDuTemps', function ($q) use ($professeur) {
                $q->where('professeur_id', $professeur->id);
            });
        } elseif ($user->role->nom === 'etudiant') {
            $etudiant = $user->etudiant;
            $query->where('etudiant_id', $etudiant->etudiant_id);
        } elseif ($user->role->nom === 'parent') {
            $parent = $user->parent;
            $etudiantIds = $parent->etudiants->pluck('etudiant_id');
            $query->whereIn('etudiant_id', $etudiantIds);
        }
        
        // Filtres optionnels
        if ($request->filled('classe_id')) {
            $query->whereHas('etudiant', function ($q) use ($request) {
                $q->where('classe_id', $request->classe_id);
            });
        }
        
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        
        if ($request->filled('date_debut') && $request->filled('date_fin')) {
            $query->whereHas('seance', function ($q) use ($request) {
                $q->whereBetween('date_seance', [$request->date_debut, $request->date_fin]);
            });
        }
        
        $presences = $query->orderBy('created_at', 'desc')->paginate(20);
        $classes = Classe::all();
        
        return view('presences.index', compact('presences', 'classes'));
    }

    /**
     * Show the form for creating a new resource.
     * Formulaire de saisie des présences pour une séance
     */
    public function create(Request $request)
    {
        $seanceId = $request->get('seance_id');
        $seance = Seance::with(['emploiDuTemps.classe.etudiants.user', 'emploiDuTemps.module'])->findOrFail($seanceId);
        
        $this->authorize('create', [Presence::class, $seance]);
        
        // Récupérer les étudiants de la classe
        $etudiants = $seance->emploiDuTemps->classe->etudiants;
        
        // Vérifier si les présences ont déjà été saisies
        $presencesExistantes = Presence::where('seance_id', $seanceId)
            ->pluck('etudiant_id')
            ->toArray();
        
        return view('presences.create', compact('seance', 'etudiants', 'presencesExistantes'));
    }

    /**
     * Store a newly created resource in storage.
     * Enregistre les présences pour une séance
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'seance_id' => 'required|exists:seances,seance_id',
            'presences' => 'required|array',
            'presences.*.etudiant_id' => 'required|exists:etudiants,etudiant_id',
            'presences.*.statut' => 'required|in:present,retard,absent',
            'presences.*.heure_arrivee' => 'nullable|date_format:H:i',
            'presences.*.remarques' => 'nullable|string|max:255',
        ]);
        
        $seance = Seance::findOrFail($validated['seance_id']);
        $this->authorize('create', [Presence::class, $seance]);
        
        DB::transaction(function () use ($validated) {
            foreach ($validated['presences'] as $presenceData) {
                // Vérifier si la présence existe déjà
                $presence = Presence::where('seance_id', $validated['seance_id'])
                    ->where('etudiant_id', $presenceData['etudiant_id'])
                    ->first();
                
                $data = [
                    'seance_id' => $validated['seance_id'],
                    'etudiant_id' => $presenceData['etudiant_id'],
                    'statut' => $presenceData['statut'],
                    'heure_arrivee' => $presenceData['statut'] === 'retard' ? 
                        Carbon::createFromFormat('H:i', $presenceData['heure_arrivee'] ?? '00:00') : null,
                    'remarques' => $presenceData['remarques'] ?? null,
                ];
                
                if ($presence) {
                    $presence->update($data);
                } else {
                    Presence::create($data);
                }
            }
        });
        
        return redirect()->route('presences.index')
            ->with('success', 'Présences enregistrées avec succès.');
    }

    /**
     * Display the specified resource.
     * Affiche les détails d'une présence
     */
    public function show(Presence $presence)
    {
        $presence->load(['etudiant.user', 'seance.emploiDuTemps.classe', 'seance.emploiDuTemps.module']);
        
        return view('presences.show', compact('presence'));
    }

    /**
     * Show the form for editing the specified resource.
     * Formulaire de modification d'une présence
     */
    public function edit(Presence $presence)
    {
        $this->authorize('update', $presence);
        
        $presence->load(['etudiant.user', 'seance.emploiDuTemps']);
        
        return view('presences.edit', compact('presence'));
    }

    /**
     * Update the specified resource in storage.
     * Met à jour une présence
     */
    public function update(Request $request, Presence $presence)
    {
        $this->authorize('update', $presence);
        
        $validated = $request->validate([
            'statut' => 'required|in:present,retard,absent',
            'heure_arrivee' => 'nullable|date_format:H:i',
            'remarques' => 'nullable|string|max:255',
            'justifie' => 'boolean',
            'motif' => 'nullable|string|max:255',
        ]);
        
        // Gérer l'heure d'arrivée pour les retards
        if ($validated['statut'] === 'retard' && isset($validated['heure_arrivee'])) {
            $validated['heure_arrivee'] = Carbon::createFromFormat('H:i', $validated['heure_arrivee']);
        } else {
            $validated['heure_arrivee'] = null;
        }
        
        $presence->update($validated);
        
        return redirect()->route('presences.index')
            ->with('success', 'Présence mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     * Supprime une présence
     */
    public function destroy(Presence $presence)
    {
        $this->authorize('delete', $presence);
        
        $presence->delete();
        
        return redirect()->route('presences.index')
            ->with('success', 'Présence supprimée avec succès.');
    }

    /**
     * Justifie une absence
     */
    public function justifier(Request $request, Presence $presence)
    {
        $this->authorize('update', $presence);
        
        $validated = $request->validate([
            'motif' => 'required|string|max:255',
        ]);
        
        $presence->justifier($validated['motif']);
        
        return redirect()->back()
            ->with('success', 'Absence justifiée avec succès.');
    }

    /**
     * Affiche les statistiques de présence
     */
    public function statistiques(Request $request)
    {
        $user = Auth::user();
        
        // Période par défaut : mois actuel
        $dateDebut = $request->get('date_debut', now()->startOfMonth()->format('Y-m-d'));
        $dateFin = $request->get('date_fin', now()->endOfMonth()->format('Y-m-d'));
        
        $query = Presence::with(['etudiant', 'seance.emploiDuTemps'])
            ->pourPeriode($dateDebut, $dateFin);
        
        // Filtrage selon le rôle
        if ($user->role->nom === 'professeur') {
            $professeur = $user->professeur;
            $query->whereHas('seance.emploiDuTemps', function ($q) use ($professeur) {
                $q->where('professeur_id', $professeur->id);
            });
        } elseif ($user->role->nom === 'etudiant') {
            $etudiant = $user->etudiant;
            $query->where('etudiant_id', $etudiant->etudiant_id);
        }
        
        $presences = $query->get();
        
        // Calcul des statistiques
        $stats = [
            'total' => $presences->count(),
            'presents' => $presences->where('statut', 'present')->count(),
            'retards' => $presences->where('statut', 'retard')->count(),
            'absents' => $presences->where('statut', 'absent')->count(),
            'justifies' => $presences->where('justifie', true)->count(),
        ];
        
        $stats['taux_presence'] = $stats['total'] > 0 ? 
            round((($stats['presents'] + $stats['retards']) / $stats['total']) * 100, 2) : 0;
        
        return view('presences.statistiques', compact('stats', 'dateDebut', 'dateFin', 'presences'));
    }

    /**
     * Saisie rapide des présences pour une séance
     */
    public function saisieRapide(Request $request)
    {
        $seanceId = $request->get('seance_id');
        $seance = Seance::with(['emploiDuTemps.classe.etudiants.user'])->findOrFail($seanceId);
        
        $this->authorize('create', [Presence::class, $seance]);
        
        $etudiants = $seance->emploiDuTemps->classe->etudiants;
        
        return view('presences.saisie-rapide', compact('seance', 'etudiants'));
    }
}
