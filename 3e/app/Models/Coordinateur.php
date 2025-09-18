<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coordinateur extends Model
{
    protected $table = 'coordinateurs';
    
    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'coordinateur_id';

    protected $fillable = [
        'niveau',
        'matricule',
    ];
    
    public function classes()
    {
        return $this->hasMany(Classe::class, 'coordinateur_id', 'coordinateur_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
