<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'user_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'mot_de_passe',
        'telephone',
        'adresse',
        'date_naissance',
        'matricule',
        'role_id'
    ];

    /**
     * Get the password for authentication.
     *
     * @return string
     */
    public function getAuthPassword()
    {
        return $this->mot_de_passe;
    }

    /**
     * Get the name of the password field.
     *
     * @return string
     */
    public function getAuthPasswordName()
    {
        return 'mot_de_passe';
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'mot_de_passe',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'mot_de_passe' => 'hashed',
            'date_naissance' => 'date',
        ];
    }

    /**
     * Get the role that owns the user.
     */
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id', 'role_id');
    }

    /**
     * Get the notifications for the user.
     */
    public function notifications()
    {
        return $this->belongsToMany(Notification::class, 'notification_users', 'user_id', 'notification_id')
                    ->withPivot('lu', 'date_lecture')
                    ->withTimestamps();
    }

    public function etudiant()
    {
        return $this->hasOne(Etudiant::class, 'user_id', 'user_id');
    }

    public function parent()
    {
        return $this->hasOne(ParentModel::class, 'user_id', 'user_id');
    }

    public function coordinateur()
    {
        return $this->hasOne(Coordinateur::class, 'user_id');
    }

    public function classe()
    {
        return $this->hasOne(Classe::class, 'user_id', 'user_id');
    }

    public function professeur(){
        return $this->hasOne(Professeur::class, 'user_id', 'user_id'); 
    }
}
