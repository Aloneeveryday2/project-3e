<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classe extends Model
{
    protected $table = 'classes';
    
    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'classe_id';

    protected $fillable = [
        'nom',
        'niveau',
        'annee',
        'coordinateur_id',
    ];

    /**
     * Get the coordinateur that owns the classe.
     */
    public function coordinateur()
    {
        return $this->belongsTo(Coordinateur::class, 'coordinateur_id', 'coordinateur_id');
    }

    /**
     * Get the etudiants for the classe.
     */
    public function etudiants()
    {
        return $this->hasMany(Etudiant::class, 'classe_id', 'classe_id');
    }

    /**
     * Get the seances for the classe.
     */
    public function seances()
    {
        return $this->hasMany(Seance::class, 'classe_id', 'classe_id');
    }

    /**
     * Get the emploi du temps for the classe.
     */
    public function emploiDuTemps()
    {
        return $this->hasMany(EmploiDuTemps::class, 'classe_id', 'classe_id');
    }
}