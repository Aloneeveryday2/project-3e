<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Etudiant;
use App\Models\Professeur;
use App\Models\EmploiDuTemps;
use App\Models\Presence;
use App\Models\Classe;
use App\Models\Coordinateur;
use App\Models\ParentModel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function dashboard()
    {
        // Statistiques principales
        $totalEtudiants = Etudiant::count();
        $totalEnseignants = Professeur::count();
        
        // Cours aujourd'hui
        $coursAujourdhui = EmploiDuTemps::whereDate('date_debut', Carbon::today())
            ->where('statut', 'planifie')
            ->count();
        
        // Taux de présence moyen (derniers 30 jours)
        $tauxPresence = $this->calculerTauxPresenceMoyen();
        
        // Données pour les graphiques
        $presenceData = $this->getDonneesPresence7Jours();
        $classData = $this->getRepartitionClasses();
        
        // Activités récentes
        $activitesRecentes = $this->getActivitesRecentes();
        
        return view('admin.dashboard', compact(
            'totalEtudiants',
            'totalEnseignants', 
            'coursAujourdhui',
            'tauxPresence',
            'presenceData',
            'classData',
            'activitesRecentes'
        ));

         
    }
    
    /**
     * Dashboard admin
     */
    public function dashboardAdmin()
    {
        return view('admin.dashboard');
    }
    
    /**
     * Calculer le taux de présence moyen
     */
    private function calculerTauxPresenceMoyen()
    {
        $totalPresences = Presence::where('created_at', '>=', Carbon::now()->subDays(30))->count();
        $presencesEffectives = Presence::where('created_at', '>=', Carbon::now()->subDays(30))
            ->where('statut', 'present')
            ->count();
            
        return $totalPresences > 0 ? ($presencesEffectives / $totalPresences) * 100 : 0;
    }
    
    /**
     * Obtenir les données de présence des 7 derniers jours
     */
    private function getDonneesPresence7Jours()
    {
        $labels = [];
        $data = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $labels[] = $date->format('D');
            
            $totalPresences = Presence::whereDate('created_at', $date)->count();
            $presencesEffectives = Presence::whereDate('created_at', $date)
                ->where('statut', 'present')
                ->count();
                
            $taux = $totalPresences > 0 ? ($presencesEffectives / $totalPresences) * 100 : 0;
            $data[] = round($taux, 1);
        }
        
        return [
            'presenceLabels' => $labels,
            'presenceValues' => $data
        ];
    }
    
    /**
     * Obtenir la répartition des étudiants par classe
     */
    private function getRepartitionClasses()
    {
        $classes = Classe::withCount('etudiants')->get();
        
        return [
            'classLabels' => $classes->pluck('nom')->toArray(),
            'classValues' => $classes->pluck('etudiants_count')->toArray()
        ];
    }
    
    /**
     * Obtenir les activités récentes
     */
    private function getActivitesRecentes()
    {
        $activites = [];
        
        // Dernières inscriptions d'étudiants
        $nouveauxEtudiants = Etudiant::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();
            
        foreach ($nouveauxEtudiants as $etudiant) {
            $activites[] = [
                'utilisateur' => 'Système',
                'date' => $etudiant->created_at->diffForHumans(),
                'type' => 'success'
            ];
        }
        
        // Derniers cours planifiés
        $derniersCours = EmploiDuTemps::with(['classe', 'module'])
            ->orderBy('created_at', 'desc')
            ->limit(2)
            ->get();
            
        foreach ($derniersCours as $cours) {
            $activites[] = [
                'description' => 'Cours planifié: ' . $cours->module->nom . ' pour ' . $cours->classe->nom,
                'utilisateur' => 'Coordinateur',
                'date' => $cours->created_at->diffForHumans(),
                'type' => 'blue'
            ];
        }
        
        // Trier par date
        usort($activites, function($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });
        
        return array_slice($activites, 0, 5);
    } 
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
