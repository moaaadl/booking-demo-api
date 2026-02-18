<?php

namespace Database\Seeders;

use App\Models\TypeNotification;
use Illuminate\Database\Seeder;

class TypeNotificationsSeeder extends Seeder
{
    public function run(): void
    {
        TypeNotification::insert([
            [
                'id_type_notification'          => 1,
                'designation_type_notification'  => 'Nouvelle demande',
                'couleur_type_notification'      => '#2196F3',
            ],
            [
                'id_type_notification'          => 2,
                'designation_type_notification'  => 'Demande confirmée',
                'couleur_type_notification'      => '#4CAF50',
            ],
            [
                'id_type_notification'          => 3,
                'designation_type_notification'  => 'Demande refusée',
                'couleur_type_notification'      => '#F44336',
            ],
            [
                'id_type_notification'          => 4,
                'designation_type_notification'  => 'Demande annulée par admin',
                'couleur_type_notification'      => '#FF9800',
            ],
            [
                'id_type_notification'          => 5,
                'designation_type_notification'  => 'Demande annulée par client',
                'couleur_type_notification'      => '#9E9E9E',
            ],
            [
                'id_type_notification'          => 6,
                'designation_type_notification'  => 'Réservation annulée',
                'couleur_type_notification'      => '#E91E63',
            ],
            [
                'id_type_notification'          => 7,
                'designation_type_notification'  => 'Rappel de réservation',
                'couleur_type_notification'      => '#00BCD4',
            ],
        ]);
    }
}
