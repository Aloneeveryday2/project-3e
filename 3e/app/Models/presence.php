<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Presence extends Model
{
    protected $table = 'presences';
    
    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'presence_id';

    protected $fillable = [
        'etudiant_id',
        'seance_id',
        'statut',
        'justifie',
        'motif',
        'heure_arrivee',
        'remarques',
    ];

    /**
     * Constantes pour les statuts de présence
     */
    const STATUT_PRESENT = 'present';
    const STATUT_RETARD = 'retard';
    const STATUT_ABSENT = 'absent';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'justifie' => 'boolean',
            'heure_arrivee' => 'datetime',
        ];
    }

    /**
     * Get the etudiant that owns the presence.
     */
    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class, 'etudiant_id', 'etudiant_id');
    }

    /**
     * Get the seance that owns the presence.
     */
    public function seance()
    {
        return $this->belongsTo(Seance::class, 'seance_id', 'seance_id');
    }

    /**
     * Get the notifications for the presence.
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class, 'presence_id', 'presence_id');
    }

    /**
     * Scopes pour filtrer les présences
     */
    public function scopePresents($query)
    {
        return $query->where('statut', self::STATUT_PRESENT);
    }

    public function scopeRetards($query)
    {
        return $query->where('statut', self::STATUT_RETARD);
    }

    public function scopeAbsents($query)
    {
        return $query->where('statut', self::STATUT_ABSENT);
    }

    public function scopeJustifies($query)
    {
        return $query->where('justifie', true);
    }

    public function scopeNonJustifies($query)
    {
        return $query->where('justifie', false);
    }

    public function scopePourPeriode($query, $dateDebut, $dateFin)
    {
        return $query->whereHas('seance', function ($q) use ($dateDebut, $dateFin) {
            $q->whereBetween('date_seance', [$dateDebut, $dateFin]);
        });
    }

    /**
     * Méthodes utilitaires
     */
    public function estPresent()
    {
        return $this->statut === self::STATUT_PRESENT;
    }

    public function estEnRetard()
    {
        return $this->statut === self::STATUT_RETARD;
    }

    public function estAbsent()
    {
        return $this->statut === self::STATUT_ABSENT;
    }

    public function estJustifie()
    {
        return $this->justifie;
    }

    /**
     * Marque la présence comme justifiée
     */
    public function justifier($motif = null)
    {
        $this->update([
            'justifie' => true,
            'motif' => $motif ?? $this->motif,
        ]);
    }

    /**
     * Calcule le temps de retard en minutes
     */
    public function getTempsRetardAttribute()
    {
        if (!$this->estEnRetard() || !$this->heure_arrivee || !$this->seance) {
            return 0;
        }

        $heureDebut = Carbon::parse($this->seance->heure_debut);
        $heureArrivee = Carbon::parse($this->heure_arrivee);

        return $heureArrivee->diffInMinutes($heureDebut);
    }

    /**
     * Obtient le statut formaté pour l'affichage
     */
    public function getStatutFormatteAttribute()
    {
        $statuts = [
            self::STATUT_PRESENT => 'Présent',
            self::STATUT_RETARD => 'En retard',
            self::STATUT_ABSENT => 'Absent',
        ];

        return $statuts[$this->statut] ?? $this->statut;
    }

    /**
     * Obtient la classe CSS pour le statut
     */
    public function getClasseCssStatutAttribute()
    {
        $classes = [
            self::STATUT_PRESENT => 'text-success',
            self::STATUT_RETARD => 'text-warning',
            self::STATUT_ABSENT => 'text-danger',
        ];

        return $classes[$this->statut] ?? 'text-muted';
    }
}
