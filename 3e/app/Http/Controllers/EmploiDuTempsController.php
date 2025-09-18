<?php

namespace App\Http\Controllers;

use App\Models\EmploiDuTemps;
use App\Models\Classe;
use App\Models\Module;
use App\Models\Professeur;
use App\Models\Coordinateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Carbon\Carbon;

class EmploiDuTempsController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     * Affiche l'emploi du temps selon le rôle de l'utilisateur
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = EmploiDuTemps::with(['classe', 'module', 'professeur', 'coordinateur']);
        
        // Filtrage selon le rôle
        if ($user->role->nom === 'professeur') {
            $professeur = Professeur::where('user_id', $user->id)->first();
            $query->where('professeur_id', $professeur->id);
        } elseif ($user->role->nom === 'etudiant') {
            $etudiant = $user->etudiant;
            $query->where('classe_id', $etudiant->classe_id);
        } elseif ($user->role->nom === 'parent') {
            $parent = $user->parent;
            $classeIds = $parent->etudiants->pluck('classe_id')->unique();
            $query->whereIn('classe_id', $classeIds);
        }
        
        // Filtres optionnels
        if ($request->filled('classe_id')) {
            $query->where('classe_id', $request->classe_id);
        }
        
        if ($request->filled('semaine')) {
            $startDate = Carbon::parse($request->semaine)->startOfWeek();
            $endDate = Carbon::parse($request->semaine)->endOfWeek();
            $query->whereBetween('date_cours', [$startDate, $endDate]);
        }
        
        $emploiDuTemps = $query->orderBy('date_cours')
                              ->orderBy('heure_debut')
                              ->paginate(20);
        
        $classes = Classe::all();
        
        return view('emploi-du-temps.index', compact('emploiDuTemps', 'classes'));
    }

    /**
     * Show the form for creating a new resource.
     * Formulaire de création d'un nouveau cours (coordinateurs uniquement)
     */
    public function create()
    {
        $this->authorize('create', EmploiDuTemps::class);
        
        $classes = Classe::all();
        $modules = Module::where('is_active', true)->get();
        $professeurs = Professeur::with('user')->get();
        
        return view('emploi-du-temps.create', compact('classes', 'modules', 'professeurs'));
    }

    /**
     * Store a newly created resource in storage.
     * Enregistre un nouveau cours dans l'emploi du temps
     */
    public function store(Request $request)
    {
        $this->authorize('create', EmploiDuTemps::class);
        
        $validated = $request->validate([
            'classe_id' => 'required|exists:classes,classe_id',
            'module_id' => 'required|exists:modules,id',
            'professeur_id' => 'required|exists:professeurs,id',
            'jour' => 'required|string|in:Lundi,Mardi,Mercredi,Jeudi,Vendredi,Samedi',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
            'salle' => 'nullable|string|max:50',
            'date_cours' => 'required|date|after_or_equal:today',
        ]);
        
        // Vérifier les conflits d'horaires
        $conflit = EmploiDuTemps::where('classe_id', $validated['classe_id'])
            ->where('date_cours', $validated['date_cours'])
            ->where('statut', '!=', 'annule')
            ->where(function ($query) use ($validated) {
                $query->whereBetween('heure_debut', [$validated['heure_debut'], $validated['heure_fin']])
                      ->orWhereBetween('heure_fin', [$validated['heure_debut'], $validated['heure_fin']])
                      ->orWhere(function ($q) use ($validated) {
                          $q->where('heure_debut', '<=', $validated['heure_debut'])
                            ->where('heure_fin', '>=', $validated['heure_fin']);
                      });
            })->exists();
            
        if ($conflit) {
            return back()->withErrors(['heure_debut' => 'Un cours est déjà programmé à cette heure pour cette classe.']);
        }
        
        $coordinateur = Coordinateur::where('user_id', Auth::id())->first();
        
        $emploiDuTemps = EmploiDuTemps::create(array_merge($validated, [
            'modifie_par' => $coordinateur->id,
            'date_modification' => now(),
        ]));
        
        return redirect()->route('emploi-du-temps.index')
                        ->with('success', 'Cours ajouté avec succès à l\'emploi du temps.');
    }

    /**
     * Display the specified resource.
     * Affiche les détails d'un cours
     */
    public function show(EmploiDuTemps $emploiDuTemps)
    {
        $emploiDuTemps->load(['classe', 'module', 'professeur', 'coordinateur']);
        
        return view('emploi-du-temps.show', compact('emploiDuTemps'));
    }

    /**
     * Show the form for editing the specified resource.
     * Formulaire de modification d'un cours (coordinateurs uniquement)
     */
    public function edit(EmploiDuTemps $emploiDuTemps)
    {
        $this->authorize('update', $emploiDuTemps);
        
        $classes = Classe::all();
        $modules = Module::where('is_active', true)->get();
        $professeurs = Professeur::with('user')->get();
        
        return view('emploi-du-temps.edit', compact('emploiDuTemps', 'classes', 'modules', 'professeurs'));
    }

    /**
     * Update the specified resource in storage.
     * Met à jour un cours existant
     */
    public function update(Request $request, EmploiDuTemps $emploiDuTemps)
    {
        $this->authorize('update', $emploiDuTemps);
        
        $validated = $request->validate([
            'classe_id' => 'required|exists:classes,classe_id',
            'module_id' => 'required|exists:modules,id',
            'professeur_id' => 'required|exists:professeurs,id',
            'jour' => 'required|string|in:Lundi,Mardi,Mercredi,Jeudi,Vendredi,Samedi',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
            'salle' => 'nullable|string|max:50',
            'date_cours' => 'required|date',
        ]);
        
        // Vérifier les conflits d'horaires (exclure le cours actuel)
        $conflit = EmploiDuTemps::where('classe_id', $validated['classe_id'])
            ->where('date_cours', $validated['date_cours'])
            ->where('edt_id', '!=', $emploiDuTemps->edt_id)
            ->where('statut', '!=', 'annule')
            ->where(function ($query) use ($validated) {
                $query->whereBetween('heure_debut', [$validated['heure_debut'], $validated['heure_fin']])
                      ->orWhereBetween('heure_fin', [$validated['heure_debut'], $validated['heure_fin']])
                      ->orWhere(function ($q) use ($validated) {
                          $q->where('heure_debut', '<=', $validated['heure_debut'])
                            ->where('heure_fin', '>=', $validated['heure_fin']);
                      });
            })->exists();
            
        if ($conflit) {
            return back()->withErrors(['heure_debut' => 'Un cours est déjà programmé à cette heure pour cette classe.']);
        }
        
        $coordinateur = Coordinateur::where('user_id', Auth::id())->first();
        
        $emploiDuTemps->update(array_merge($validated, [
            'modifie_par' => $coordinateur->id,
            'date_modification' => now(),
        ]));
        
        return redirect()->route('emploi-du-temps.index')
                        ->with('success', 'Cours modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     * Supprime un cours de l'emploi du temps
     */
    public function destroy(EmploiDuTemps $emploiDuTemps)
    {
        $this->authorize('delete', $emploiDuTemps);
        
        $emploiDuTemps->delete();
        
        return redirect()->route('emploi-du-temps.index')
                        ->with('success', 'Cours supprimé avec succès.');
    }

    /**
     * Annule un cours
     */
    public function annuler(Request $request, EmploiDuTemps $emploiDuTemps)
    {
        $this->authorize('update', $emploiDuTemps);
        
        $validated = $request->validate([
            'motif_modification' => 'required|string|max:255',
        ]);
        
        $coordinateur = Coordinateur::where('user_id', Auth::id())->first();
        
        $emploiDuTemps->annuler($validated['motif_modification'], $coordinateur->id);
        
        return redirect()->route('emploi-du-temps.index')
                        ->with('success', 'Cours annulé avec succès.');
    }

    /**
     * Reporte un cours à une nouvelle date/heure
     */
    public function reporter(Request $request, EmploiDuTemps $emploiDuTemps)
    {
        $this->authorize('update', $emploiDuTemps);
        
        $validated = $request->validate([
            'nouvelle_date' => 'required|date|after_or_equal:today',
            'nouvelle_heure_debut' => 'required|date_format:H:i',
            'nouvelle_heure_fin' => 'required|date_format:H:i|after:nouvelle_heure_debut',
            'nouvelle_salle' => 'nullable|string|max:50',
            'motif_modification' => 'required|string|max:255',
        ]);
        
        // Vérifier les conflits pour la nouvelle date/heure
        $conflit = EmploiDuTemps::where('classe_id', $emploiDuTemps->classe_id)
            ->where('date_cours', $validated['nouvelle_date'])
            ->where('edt_id', '!=', $emploiDuTemps->edt_id)
            ->where('statut', '!=', 'annule')
            ->where(function ($query) use ($validated) {
                $query->whereBetween('heure_debut', [$validated['nouvelle_heure_debut'], $validated['nouvelle_heure_fin']])
                      ->orWhereBetween('heure_fin', [$validated['nouvelle_heure_debut'], $validated['nouvelle_heure_fin']])
                      ->orWhere(function ($q) use ($validated) {
                          $q->where('heure_debut', '<=', $validated['nouvelle_heure_debut'])
                            ->where('heure_fin', '>=', $validated['nouvelle_heure_fin']);
                      });
            })->exists();
            
        if ($conflit) {
            return back()->withErrors(['nouvelle_heure_debut' => 'Un cours est déjà programmé à cette heure pour cette classe.']);
        }
        
        $coordinateur = Coordinateur::where('user_id', Auth::id())->first();
        
        $emploiDuTemps->reporter(
            $validated['nouvelle_date'],
            $validated['nouvelle_heure_debut'],
            $validated['nouvelle_heure_fin'],
            $validated['nouvelle_salle'] ?? null,
            $validated['motif_modification'],
            $coordinateur->id
        );
        
        return redirect()->route('emploi-du-temps.index')
                        ->with('success', 'Cours reporté avec succès.');
    }

    /**
     * Affiche l'emploi du temps d'une classe spécifique
     */
    public function parClasse(Classe $classe, Request $request)
    {
        $semaine = $request->get('semaine', now()->format('Y-m-d'));
        $startDate = Carbon::parse($semaine)->startOfWeek();
        $endDate = Carbon::parse($semaine)->endOfWeek();
        
        $emploiDuTemps = EmploiDuTemps::with(['module', 'professeur'])
            ->where('classe_id', $classe->classe_id)
            ->whereBetween('date_cours', [$startDate, $endDate])
            ->orderBy('date_cours')
            ->orderBy('heure_debut')
            ->get();
            
        return view('emploi-du-temps.par-classe', compact('classe', 'emploiDuTemps', 'semaine'));
     }
}
