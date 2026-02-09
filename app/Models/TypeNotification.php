<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TypeNotification extends Model
{
    protected $primaryKey = 'id_type_notification';

    protected $fillable = [
        'designation_type_notification',
        'couleur_type_notification'
    ];

    public function notification(): HasMany
    {
        return $this->hasMany(Notification::class, 'id_type_notification', 'id_type_notification');
    }

}
