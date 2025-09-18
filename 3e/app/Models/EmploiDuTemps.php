<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmploiDuTemps extends Model
{
    protected $table = 'emploi_du_temps';
    
    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'edt_id';

    protected $fillable = [
        'classe_id',
        'module_id',
        'professeur_id',
        'jour',
        'heure_debut',
        'heure_fin',
        'salle',
        'statut',
        'motif_modification',
        'date_cours',
        'nouvelle_date',
        'nouvelle_heure_debut',
        'nouvelle_heure_fin',
        'nouvelle_salle',
        'modifie_par',
        'date_modification',
    ];

    protected $casts = [
        'date_cours' => 'date',
        'nouvelle_date' => 'date',
        'date_modification' => 'datetime',
        'heure_debut' => 'datetime:H:i',
        'heure_fin' => 'datetime:H:i',
        'nouvelle_heure_debut' => 'datetime:H:i',
        'nouvelle_heure_fin' => 'datetime:H:i',
    ];

    /**
     * Get the classe that owns the emploi du temps.
     */
    public function classe()
    {
        return $this->belongsTo(Classe::class, 'classe_id', 'classe_id');
    }

    /**
     * Get the module associated with this emploi du temps.
     */
    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    /**
     * Get the professeur associated with this emploi du temps.
     */
    public function professeur()
    {
        return $this->belongsTo(Professeur::class);
    }

    /**
     * Get the coordinateur who modified this emploi du temps.
     */
    public function coordinateur()
    {
        return $this->belongsTo(Coordinateur::class, 'modifie_par');
    }

    /**
     * Scope pour filtrer les cours programmés
     */
    public function scopeProgrammes($query)
    {
        return $query->where('statut', 'programme');
    }

    /**
     * Scope pour filtrer les cours annulés
     */
    public function scopeAnnules($query)
    {
        return $query->where('statut', 'annule');
    }

    /**
     * Scope pour filtrer les cours reportés
     */
    public function scopeReportes($query)
    {
        return $query->where('statut', 'reporte');
    }

    /**
     * Marquer un cours comme annulé
     */
    public function annuler($motif, $coordinateur_id)
    {
        $this->update([
            'statut' => 'annule',
            'motif_modification' => $motif,
            'modifie_par' => $coordinateur_id,
            'date_modification' => now(),
        ]);
    }

    /**
     * Reporter un cours
     */
    public function reporter($nouvelle_date, $nouvelle_heure_debut, $nouvelle_heure_fin, $nouvelle_salle, $motif, $coordinateur_id)
    {
        $this->update([
            'statut' => 'reporte',
            'nouvelle_date' => $nouvelle_date,
            'nouvelle_heure_debut' => $nouvelle_heure_debut,
            'nouvelle_heure_fin' => $nouvelle_heure_fin,
            'nouvelle_salle' => $nouvelle_salle,
            'motif_modification' => $motif,
            'modifie_par' => $coordinateur_id,
            'date_modification' => now(),
        ]);
    }

    /**
     * Vérifier si le cours est modifié (annulé ou reporté)
     */
    public function estModifie()
    {
        return in_array($this->statut, ['annule', 'reporte']);
    }

    /**
     * Obtenir les informations effectives du cours (originales ou modifiées)
     */
    public function getInfosEffectives()
    {
        if ($this->statut === 'reporte') {
            return [
                'date' => $this->nouvelle_date,
                'heure_debut' => $this->nouvelle_heure_debut,
                'heure_fin' => $this->nouvelle_heure_fin,
                'salle' => $this->nouvelle_salle ?? $this->salle,
            ];
        }

        return [
            'date' => $this->date_cours,
            'heure_debut' => $this->heure_debut,
            'heure_fin' => $this->heure_fin,
            'salle' => $this->salle,
        ];
    }
}