<?php

namespace App\Models;

use App\Models\Classe;
use App\Models\Presence;
use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    protected $table = 'etudiants';
    protected $primaryKey = 'etudiant_id';

    protected $fillable = [
        'user_id',
        'matricule',
        'classe_id',
    ];
 
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /**
     * Get the classe that owns the etudiant.
     */
    public function classe()
    {
        return $this->belongsTo(Classe::class, 'classe_id', 'classe_id');
    }

    /**
     * Get the presences for the etudiant.
     */
    public function presences()
    {
        return $this->hasMany(Presence::class, 'etudiant_id', 'etudiant_id');
    }

    /**
     * Get the absences for the etudiant.
     */
    public function absences()
    {
        return $this->hasMany(Presence::class, 'etudiant_id', 'etudiant_id')
                    ->where('statut', 'absent');
    }

    /**
     * Calculer le taux d'absence de l'étudiant
     * 
     * @return float Le taux d'absence en pourcentage
     */
    public function getTauxAbsence(): float
    {
        $totalSeances = $this->presences()->count();
        
        if ($totalSeances === 0) {
            return 0.0;
        }
        
        $absences = $this->presences()
            ->where('statut', 'absent')
            ->count();
            
        return ($absences / $totalSeances) * 100;
    }

    /**
     * Vérifier si l'étudiant doit être exclu (taux d'absence >= 30%)
     * 
     * @return bool
     */
    public function estExclu(): bool
    {
        return $this->getTauxAbsence() >= 30.0;
    }

    /**
     * Vérifier si l'étudiant est en danger d'exclusion (taux d'absence >= 20% et < 30%)
     * 
     * @return bool
     */
    public function estEnDanger(): bool
    {
        $tauxAbsence = $this->getTauxAbsence();
        return $tauxAbsence >= 20.0 && $tauxAbsence < 30.0;
    }

    /**
     * Obtenir le statut de l'étudiant basé sur son taux d'absence
     * 
     * @return string
     */
    public function getStatutEtudiant(): string
    {
        if ($this->estExclu()) {
            return 'exclu';
        }

        $tauxAbsence = $this->getTauxAbsence();

        if ($tauxAbsence >= 20.0) {
            return 'en_danger';
        } elseif ($tauxAbsence >= 10.0) {
            return 'attention';
        }

        return 'ok';
    }


    /**
     * Scope pour obtenir les étudiants exclus
     */
    public function scopeExclus($query)
    {
        return $query->whereHas('presences', function($q) {
            $totalSeances = $q->count();
            $absences = $q->where('statut', 'absent')->count();
            return $totalSeances > 0 && ($absences / $totalSeances) >= 0.30;
        });
    }

    /**
      * Scope pour obtenir les étudiants en danger d'exclusion
      */
     public function scopeEnDanger($query)
     {
         return $query->whereHas('presences', function($q) {
             $totalSeances = $q->count();
             $absences = $q->where('statut', 'absent')->count();
             return $totalSeances > 0 && ($absences / $totalSeances) >= 0.20 && ($absences / $totalSeances) < 0.30;
         });
     }

     /**
      * Mettre à jour le statut de l'étudiant basé sur son taux d'absence
      * 
      * @return bool
      */
     public function mettreAJourStatut(): bool
     {
         $nouveauStatut = $this->getStatutEtudiant();
         
         if ($this->statut !== $nouveauStatut) {
             $this->update(['statut' => $nouveauStatut]);
             
             // Créer une notification si l'étudiant est exclu
             if ($nouveauStatut === 'exclu') {
                 $this->creerNotificationExclusion();
             }
             
             return true;
         }
         
         return false;
     }

     /**
      * Créer une notification d'exclusion pour l'étudiant
      */
     private function creerNotificationExclusion(): void
     {
         $typeNotification = \App\Models\TypeNotification::where('nom', 'Absence')->first();
         
         if ($typeNotification) {
             \App\Models\Notification::create([
                 'type_id' => $typeNotification->type_id,
                 'titre' => 'Exclusion pour absence excessive',
                 'contenu' => "L'étudiant {$this->prenom} {$this->nom} (Matricule: {$this->matricule}) a été exclu pour un taux d'absence de " . number_format($this->getTauxAbsence(), 2) . "% (≥ 30%).",
             ]);
         }
     }

     /**
      * Commande pour mettre à jour le statut de tous les étudiants
      * 
      * @return int Nombre d'étudiants mis à jour
      */
     public static function mettreAJourTousLesStatuts(): int
     {
         $etudiants = self::with('presences')->get();
         $misAJour = 0;
         
         foreach ($etudiants as $etudiant) {
             if ($etudiant->mettreAJourStatut()) {
                 $misAJour++;
             }
         }
         
         return $misAJour;
     }

     /**
      * Get the user that owns the etudiant.
      */

    // Méthode pour calculer le taux de présence
    public function calculerTauxPresence()
    {
        $totalSeances = $this->presences()->count();
        $presentes = $this->presences()->where('statut', 'present')->count();

        if ($totalSeances === 0) {
            return 0; // éviter division par 0
        }

        return round(($presentes / $totalSeances) * 100, 2);
    }

    /**
     * Get the parents for the etudiant.
     */
    public function parents()
    {
        return $this->belongsToMany(ParentModel::class, 'parent_etudiant', 'etudiant_id', 'parent_id');
    }
     
 }
