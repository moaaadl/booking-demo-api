<?php

// app/Models/TypeDemandeur.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TypeDemandeur extends Model
{
    protected $table = 'type_demandeurs';
    protected $primaryKey = 'id_type_demandeur';
    
    protected $fillable = [
        'libelle_type_demandeur',
    ];
    
    public function demandeReservations(): HasMany
    {
        return $this->hasMany(DemandeReservation::class, 'id_type_demandeur', 'id_type_demandeur');
    }
}