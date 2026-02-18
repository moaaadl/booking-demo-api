<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    protected $primaryKey = 'id_notification';

    protected $fillable = [
        'titre_notification',
        'titre_notification_en',
        'message_notification',
        'message_notification_en',
        'date_notification',
        'heure_notification',
        'est_lue_notification',
        'date_lecutre_notification',
        'heure_lecture_notification',
        'id_type_notification',
        'id_client',
        'id_demande_reservation',
        'id_reservation',
    ];

    public function typeNotification(): BelongsTo
    {
        return $this->belongsTo(TypeNotification::class, 'id_type_notification', 'id_type_notification');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'id_client', 'id_client');
    }

    public function demandeReservation(): BelongsTo
    {
        return $this->belongsTo(DemandeReservation::class, 'id_demande_reservation', 'id_demande_reservation');
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class, 'id_reservation', 'id_reservation');
    }
}
