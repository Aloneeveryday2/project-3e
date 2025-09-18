<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypeNotification extends Model
{
    protected $table = 'type_notifications';
    
    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'type_id';

    protected $fillable = [
        'nom',
    ];

    /**
     * Get the notifications for the type.
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class, 'type_id', 'type_id');
    }
}