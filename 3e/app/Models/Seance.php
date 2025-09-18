<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seance extends Model
{
    protected $table = 'seances';
    
    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'seance_id';

    protected $fillable = [
        'classe_id',
        'module_id',
        'professeur_id',
        'date',
        'heure_debut',
        'heure_fin',
        'type',
        'salle',
        'statut',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'heure_debut' => 'datetime:H:i',
            'heure_fin' => 'datetime:H:i',
        ];
    }

    /**
     * Get the classe that owns the seance.
     */
    public function classe()
    {
        return $this->belongsTo(Classe::class, 'classe_id', 'classe_id');
    }

    /**
     * Get the module that owns the seance.
     */
    public function module()
    {
        return $this->belongsTo(Module::class, 'module_id', 'module_id');
    }

    /**
     * Get the professeur that owns the seance.
     */
    public function professeur()
    {
        return $this->belongsTo(Professeur::class, 'professeur_id', 'id');
    }

    /**
     * Get the presences for the seance.
     */
    public function presences()
    {
        return $this->hasMany(Presence::class, 'seance_id', 'seance_id');
    }

    /**
     * Get the notifications for the seance.
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class, 'seance_id', 'seance_id');
    }
}