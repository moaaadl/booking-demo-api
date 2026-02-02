<?php

namespace Database\Seeders;

use App\Models\StatusReservation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusReservationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        StatusReservation::insert([
            [
                "id_status_reservation" => 2,
                "libelle_status_reservation" => "Confirmée",
                "couleur_status_reservation" => "#57d53b"
            ],
            [
                "id_status_reservation" => 3,
                "libelle_status_reservation" => "Refusée",
                "couleur_status_reservation" => "#ed0000"
            ],
            [
                "id_status_reservation" => 4,
                "libelle_status_reservation" => "Annulée",
                "couleur_status_reservation" => "#000000"
            ]
        ]);
    }
}
