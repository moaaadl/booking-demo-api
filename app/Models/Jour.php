<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jour extends Model
{
    protected $table = 'jours';
    protected $primaryKey = 'id_jour';
    protected $fillable = [
        'date_jour',
        'heure_debut_jour',
        'heure_fin_jour',
        'id_interval_jour',
    ];

    protected $casts = [
        'date_jour' => 'date:Y-m-d', // Formats to YYYY-MM-DD
        'heure_debut_jour' => 'datetime:H:i', // Formats to HH:MM
        'heure_fin_jour' => 'datetime:H:i', // Formats to HH:MM
    ];

    public function intervalJour(): BelongsTo
    {
        return $this->belongsTo(IntervalJour::class, 'id_interval_jour', 'id_interval_jour');
    }
    
    public function demandeReservations(): HasMany
    {
        return $this->hasMany(DemandeReservation::class, 'id_jour', 'id_jour');
    }
    
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'id_jour', 'id_jour');
    }
}