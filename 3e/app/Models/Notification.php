<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notifications';
    
    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'notification_id';

    protected $fillable = [
        'type_id',
        'titre',
        'contenu',
        'seance_id',
        'presence_id',
    ];

    /**
     * Get the type that owns the notification.
     */
    public function type()
    {
        return $this->belongsTo(TypeNotification::class, 'type_id', 'type_id');
    }

    /**
     * Get the seance that owns the notification.
     */
    public function seance()
    {
        return $this->belongsTo(Seance::class, 'seance_id', 'seance_id');
    }

    /**
     * Get the presence that owns the notification.
     */
    public function presence()
    {
        return $this->belongsTo(Presence::class, 'presence_id', 'presence_id');
    }

    /**
     * Get the users for the notification.
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'notification_users', 'notification_id', 'user_id')
                    ->withPivot('lu', 'date_lecture')
                    ->withTimestamps();
    }
}