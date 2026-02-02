<?php

namespace Database\Seeders;

use App\Models\ValeurNutritiveMoyenne;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ValeurNutritiveMoyennesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ValeurNutritiveMoyenne::insert([
            [
                'id_valeur_nutritive_moyenne' => 1,
                'quantite_g' => 100,
                'energie_kcal' => 260,
                'energie_kj' => 1101,
                'proteines_g' => 8.1,
                'lipides_g' => 2.1,
                'acides_gras_s_g' => 0.5,
                'acides_gras_mi_g' => 0.4,
                'acides_gras_pi_g' => 0.8,
                'cholesterol_mg' => 1.0,
                'hydrates_de_carb_g' => 52.0,
                'mono_disacchar_g' => 3.4,
                'polysaccharides_g' => 48.6,
                'fibres_g' => 2.7,
                'eau_ml' => 36.0,
                'id_aliment' => 1
            ],
            [
                'id_valeur_nutritive_moyenne' => 2,
                'quantite_g' => 100,
                'energie_kcal' => 226,
                'energie_kj' => 957,
                'proteines_g' => 8.1,
                'lipides_g' => 1.5,
                'acides_gras_s_g' => 0.2,
                'acides_gras_mi_g' => 0.1,
                'acides_gras_pi_g' => 0.6,
                'cholesterol_mg' => 0,
                'hydrates_de_carb_g' => 44.9,
                'mono_disacchar_g' => 2.1,
                'polysaccharides_g' => 42.8,
                'fibres_g' => 8.3,
                'eau_ml' => 37.4,
                'id_aliment' => 2
            ],
            [
                'id_valeur_nutritive_moyenne' => 3,
                'quantite_g' => 100,
                'energie_kcal' => 269,
                'energie_kj' => 1139,
                'proteines_g' => 7.0,
                'lipides_g' => 4.5,
                'acides_gras_s_g' => 1.7,
                'acides_gras_mi_g' => 1.2,
                'acides_gras_pi_g' => 1.1,
                'cholesterol_mg' => 5.7,
                'hydrates_de_carb_g' => 49.9,
                'mono_disacchar_g' => 14.1,
                'polysaccharides_g' => 35.7,
                'fibres_g' => 1.5,
                'eau_ml' => 36.8,
                'id_aliment' => 3
            ]

        ]);
    }
}
