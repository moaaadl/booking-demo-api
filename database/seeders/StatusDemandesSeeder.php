<?php

namespace Database\Seeders;

use App\Models\StatusDemande;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusDemandesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        StatusDemande::insert([
            [
                "id_status_demande" => 1,
                "libelle_status_demande" => "En Attente",
                "couleur_status_demande" => "#ff7f00"
            ],
            [
                "id_status_demande" => 2,
                "libelle_status_demande" => "Confirmée",
                "couleur_status_demande" => "#57d53b"
            ],
            [
                "id_status_demande" => 3,
                "libelle_status_demande" => "Refusée",
                "couleur_status_demande" => "#ed0000"
            ],
            [
                "id_status_demande" => 4,
                "libelle_status_demande" => "Annulée",
                "couleur_status_demande" => "#000000"
            ]

        ]);
    }
}
