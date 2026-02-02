<?php

// app/Models/Service.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $primaryKey = 'id_service';

    protected $fillable = [
        'code_service',
        'libelle_service',
        'couleur_service',
        'id_categorie_service',
        'prix_service',
        'nombre_limite_reservation_service_par_intervalle',
        'actif_service'
    ];

    public function demandeReservations(): HasMany {
        return $this->hasMany(DemandeReservation::class, 'id_service', 'id_service');
    }

    public function reservations(): HasMany {
        return $this->hasMany(Reservation::class, 'id_service', 'id_service');
    }

    public function categorieService(): BelongsTo {
        return $this->belongsTo(CategorieService::class, 'id_categorie_service', 'id_categorie_service');
    }
}
