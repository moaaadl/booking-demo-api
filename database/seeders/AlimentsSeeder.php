<?php

namespace Database\Seeders;

use App\Models\Aliment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AlimentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Aliment::insert([
            [
                'id_aliment' => 1,
                'nom_aliment' => "pain marocain",
                'ingredients_base' => "",
                'mode_cuisson_aliment' => "",
                'mode_consommation_aliment' => "",
                'image_aliment' => "aliments/pain_marocain.jpeg",
                'id_groupe_aliment' => 2,
            ],
            [
                'id_aliment' => 2,
                'nom_aliment' => "pain marocain a la poele",
                'ingredients_base' => "",
                'mode_cuisson_aliment' => "",
                'mode_consommation_aliment' => "",
                'image_aliment' => "aliments/pain_marocanie_a_la_poele.jpeg",
                'id_groupe_aliment' => 2,
            ],
            [
                'id_aliment' => 3,
                'nom_aliment' => "pain sucre au sesame",
                'ingredients_base' => "",
                'mode_cuisson_aliment' => "",
                'mode_consommation_aliment' => "",
                'image_aliment' => "aliments/pain_sucre_au_sesame.jpeg",
                'id_groupe_aliment' => 2,
            ],

        ]);
    }
}
