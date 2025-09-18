<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $table = 'modules';
    
    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'module_id';

    protected $fillable = [
        'code',
        'nom',
        'description',
    ];

    /**
     * Get the seances for the module.
     */
    public function seances()
    {
        return $this->hasMany(Seance::class, 'module_id', 'module_id');
    }

    /**
     * Get the professeurs for the module.
     */
    public function professeurs()
    {
        return $this->belongsToMany(Professeur::class, 'professeur_module', 'module_id', 'professeur_id');
    }
}