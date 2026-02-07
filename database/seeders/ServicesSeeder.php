<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServicesSeeder extends Seeder
{
    public function run(): void
    {
<<<<<<< HEAD
    Service::insert([ [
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
        'code_service' => "#soin de cheveux",
        'libelle_service' => "soin de cheveux",
        'couleur_service' => "#eaff00ff",
        'id_categorie_service' => 1,
        'prix_service' => 150,
        'nombre_limite_reservation_service_par_intervalle' => 1,
        'actif_service' => 1,
         ],
         [
        'id_service' => 5,
        'code_service' => "#soin de corps",
        'libelle_service' => "soin de corps",
        'couleur_service' => "#3508edff",
        'id_categorie_service' => 1,
        'prix_service' => 180,
        'nombre_limite_reservation_service_par_intervalle' => 1,
        'actif_service' => 1,
         ],
         [
        'id_service' => 4,
        'code_service' => "#test non actif",
        'libelle_service' => "test non actif",
        'couleur_service' => "#ff9100ff",
        'id_categorie_service' => 1,
        'prix_service' => 180,
        'nombre_limite_reservation_service_par_intervalle' => 1,
        'actif_service' => 0,
         ],
    ]);
=======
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
>>>>>>> 9dc70f2c05af9b7e0274aaff28e5987480f38b5f
    }
}