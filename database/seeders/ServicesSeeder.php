<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServicesSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'id_service' => 1,
                'code_service' => "#massage",
                'libelle_service' => "massage",
                'couleur_service' => "#FF0000",
                'id_categorie_service' => 1,
                'prix_service' => 250,
                'nombre_limite_reservation_service_par_intervalle' => 1,
                'actif_service' => 1,
            ],
            [
                'id_service' => 2,
                'code_service' => "#soin de visage",
                'libelle_service' => "soin de visage",
                'couleur_service' => "#00FF00",
                'id_categorie_service' => 1,
                'prix_service' => 200,
                'nombre_limite_reservation_service_par_intervalle' => 1,
                'actif_service' => 1,
            ],
            [
                'id_service' => 3,
                'code_service' => "#manucure",
                'libelle_service' => "manucure",
                'couleur_service' => "#0000FF",
                'id_categorie_service' => 1,
                'prix_service' => 150,
                'nombre_limite_reservation_service_par_intervalle' => 1,
                'actif_service' => 1,
            ],
            [
                'id_service' => 4,
                'code_service' => "#pedicure",
                'libelle_service' => "pedicure",
                'couleur_service' => "#FFFF00",
                'id_categorie_service' => 1,
                'prix_service' => 150,
                'nombre_limite_reservation_service_par_intervalle' => 1,
                'actif_service' => 1,
            ],
        ];

        foreach ($services as $service) {
            DB::table('services')->updateOrInsert(
                ['id_service' => $service['id_service']], // Look for this
                $service // Update or Insert this
            );
        }
    }
}