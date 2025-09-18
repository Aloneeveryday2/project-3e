<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Etudiant;

class UpdateEtudiantStatuts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'etudiants:update-statuts {--force : Forcer la mise à jour même si aucun changement}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Met à jour le statut des étudiants basé sur leur taux d\'absence (exclusion automatique à 30%)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Début de la mise à jour des statuts des étudiants...');
        
        $startTime = microtime(true);
        
        try {
            $nombreMisAJour = Etudiant::mettreAJourTousLesStatuts();
            
            $endTime = microtime(true);
            $executionTime = round($endTime - $startTime, 2);
            
            if ($nombreMisAJour > 0) {
                $this->info("✅ {$nombreMisAJour} étudiant(s) ont eu leur statut mis à jour.");
                
                // Afficher les statistiques
                $this->displayStatistics();
            } else {
                $this->info('ℹ️  Aucun étudiant n\'a eu besoin de mise à jour de statut.');
            }
            
            $this->info("⏱️  Temps d'exécution: {$executionTime}s");
            
        } catch (\Exception $e) {
            $this->error('❌ Erreur lors de la mise à jour des statuts: ' . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
    
    /**
     * Afficher les statistiques des statuts des étudiants
     */
    private function displayStatistics(): void
    {
        $this->info('\n📊 Statistiques des statuts:');
        
        $stats = [
            'Normal' => Etudiant::where('statut', 'normal')->count(),
            'Attention' => Etudiant::where('statut', 'attention')->count(),
            'En danger' => Etudiant::where('statut', 'en_danger')->count(),
            'Exclus' => Etudiant::where('statut', 'exclu')->count(),
        ];
        
        foreach ($stats as $statut => $count) {
            $emoji = match($statut) {
                'Normal' => '✅',
                'Attention' => '⚠️',
                'En danger' => '🚨',
                'Exclus' => '❌',
                default => '📊'
            };
            
            $this->line("  {$emoji} {$statut}: {$count} étudiant(s)");
        }
        
        $total = array_sum($stats);
        $this->info("\n📈 Total: {$total} étudiant(s)");
    }
}
