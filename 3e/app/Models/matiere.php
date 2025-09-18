<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class matiere extends Model
{
    protected $table = 'matieres';

    protected $fillable = [
        'nom',
        'enseignant_id',
        'coefficient',
        'nombre_heures',
        'is_active',
        'code',
    ];

    public function enseignant()
    {
        return $this->belongsTo(user::class);
    }

    public function etudiants()
    {
        return $this->belongsToMany(etudiant::class, 'presences')
            ->withPivot('note')
            ->withTimestamps();
    }

    public function presences()
    {
        return $this->hasMany(presence::class);
    }

    public function salleClasse()
    {
        return $this->belongsTo(salle_classe::class);
    }

}
