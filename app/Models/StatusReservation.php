<?php

// app/Models/StatusReservation.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StatusReservation extends Model
{
    protected $table = 'status_reservations';
    protected $primaryKey = 'id_status_reservation';
    
    protected $fillable = [
        'libelle_status_reservation',
    ];
    
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'id_status_reservation', 'id_status_reservation');
    }
}
