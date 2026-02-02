<?php

// app/Models/DemandeReservation.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DemandeReservation extends Model
{
    protected $table = 'demande_reservations';
    protected $primaryKey = 'id_demande_reservation';

    protected $fillable = [
        'id_status_demande',
        'code_demande_reservation',
        'nom_client_demande_reservation',
        'prenom_client_demande_reservation',
        'telephone_client_demande_reservation',
        'date_demande_reservation',
        'horaire_debut_demande_reservation',
        'horaire_fin_demande_reservation',
        'commentaire_demande_reservation',
        'id_service',
        'id_jour',
        'id_type_demandeur',
        'id_client',
        'prix_demande_reservation'
    ];

    protected $casts = [
        'date_demande_reservation' => 'date',
        'horaire_debut_demande_reservation' => 'datetime',
        'horaire_fin_demande_reservation' => 'datetime',
    ];

    public function statusDemande(): BelongsTo
    {
        return $this->belongsTo(StatusDemande::class, 'id_status_demande', 'id_status_demande');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'id_service', 'id_service');
    }

    public function jour(): BelongsTo
    {
        return $this->belongsTo(Jour::class, 'id_jour', 'id_jour');
    }

    public function typeDemandeur(): BelongsTo
    {
        return $this->belongsTo(TypeDemandeur::class, 'id_type_demandeur', 'id_type_demandeur');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'id_client', 'id_client');
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class, 'id_demande_reservation', 'id_demande_reservation');
    }
}
