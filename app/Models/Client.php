<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $primaryKey = 'id_client';
    protected $fillable = [
        'code_client',
        'nom_client',
        'prenom_client',
        'telephone_client',
        'possede_compte_utilisateur_client',
        'id_user',
        'compte_client_active'
    ];

    public function demandeReservations(): HasMany
    {
        return $this->hasMany(DemandeReservation::class, 'id_client', 'id_client');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'id_client', 'id_client');
    }

    public function user(): BelongsTo{
        return $this->belongsTo(User::class, "id_user","id");
    }

    public function alimentClients(){
        return $this->hasMany(AlimentClient::class, 'id_client', 'id_client');
    }
}