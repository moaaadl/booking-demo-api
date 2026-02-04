<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServicesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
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
    }
}
