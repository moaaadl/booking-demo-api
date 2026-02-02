<?php

// app/Models/StatusDemande.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StatusDemande extends Model
{
    protected $table = 'status_demandes';
    protected $primaryKey = 'id_status_demande';
    
    protected $fillable = [
        'libelle_status_demande',
        'couleur_status_demande'
    ];
    
    public function demandeReservations(): HasMany
    {
        return $this->hasMany(DemandeReservation::class, 'id_status_demande', 'id_status_demande');
    }
}