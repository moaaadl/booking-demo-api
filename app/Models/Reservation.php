<?php

// app/Models/Reservation.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Reservation extends Model
{
    protected $table = 'reservations';
    protected $primaryKey = 'id_reservation';

    protected $fillable = [
        'code_reservation',
        'id_status_reservation',
        'id_client',
        'id_demande_reservation',
        'date_reservation',
        'horaire_debut_reservation',
        'horaire_fin_reservation',
        'commentaire_reservation',
        'id_service',
        'prix_reservation',
        'id_jour',
        'nom_personne',
        'prenom_personne',
        'email_personne',
        'telephone_personne',
    ];

    protected $casts = [
        'date_reservation' => 'date',
        'horaire_debut_reservation' => 'datetime',
        'horaire_fin_reservation' => 'datetime',
    ];

    public function statusReservation(): BelongsTo
    {
        return $this->belongsTo(StatusReservation::class, 'id_status_reservation', 'id_status_reservation');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'id_client', 'id_client');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'id_service', 'id_service');
    }

    public function jour(): BelongsTo
    {
        return $this->belongsTo(Jour::class, 'id_jour', 'id_jour');
    }

    public function demandeReservation(): HasOne
    {
        return $this->hasOne(DemandeReservation::class, 'id_demande_reservation', 'id_demande_reservation');
    }
}