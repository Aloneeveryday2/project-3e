<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Professeur extends Model
{
    protected $table = 'professeurs';
    
    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    protected $fillable = [
        'user_id',
        'matricule',
    ];

    /**
     * Get the user that owns the professeur.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /**
     * Get the modules for the professeur.
     */
    public function modules()
    {
        return $this->belongsToMany(Module::class, 'professeur_module', 'professeur_id', 'module_id');
    }

    /**
     * Get the seances for the professeur.
     */
    public function seances()
    {
        return $this->hasMany(Seance::class, 'professeur_id', 'id');
    }

    /**
     * Get the emploi du temps for the professeur.
     */
    public function emploiDuTemps()
    {
        return $this->hasMany(EmploiDuTemps::class, 'professeur_id', 'id');
    }
}