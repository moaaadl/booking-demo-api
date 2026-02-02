<?php

namespace Database\Seeders;

use App\Models\Portion;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PortionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Portion::insert([
            [
                'id_portion' => 1,
                'type_portion' => 'b',
                'valeur_portion' => 50,
                'image_portion' => "aliments/pain_marocaine_A.jpeg",
                'id_aliment' => 1
            ],
            [
                'id_portion' => 2,
                'type_portion' => 'd',
                'valeur_portion' => 100,
                'image_portion' => "aliments/pain_marocaine_B.jpeg",
                'id_aliment' => 1
            ],
            [
                'id_portion' => 3,
                'type_portion' => 'f',
                'valeur_portion' => 200,
                'image_portion' => "aliments/pain_marocaine_C.jpeg",
                'id_aliment' => 1
            ],
            [
                'id_portion' => 4,
                'type_portion' => 'b',
                'valeur_portion' => 69,
                'image_portion' => "aliments/pain_marocaine_a_la_poele_A.jpeg",
                'id_aliment' => 2
            ],
            [
                'id_portion' => 5,
                'type_portion' => 'd',
                'valeur_portion' => 138,
                'image_portion' => "aliments/pain_marocaine_a_la_poele_B.jpeg",
                'id_aliment' => 2
            ],
            [
                'id_portion' => 6,
                'type_portion' => 'f',
                'valeur_portion' => 275,
                'image_portion' => "aliments/pain_marocaine_a_la_poele_C.jpeg",
                'id_aliment' => 2
            ],
            [
                'id_portion' => 7,
                'type_portion' => 'b',
                'valeur_portion' => 29,
                'image_portion' => "aliments/pain_sucr_au_sesame_et_a_anis_A.jpeg",
                'id_aliment' => 3
            ],
            [
                'id_portion' => 8,
                'type_portion' => 'd',
                'valeur_portion' => 57,
                'image_portion' => "aliments/pain_sucr_au_sesame_et_a_anis_B.jpeg",
                'id_aliment' => 3
            ],
            [
                'id_portion' => 9,
                'type_portion' => 'f',
                'valeur_portion' => 114,
                'image_portion' => "aliments/pain_sucr_au_sesame_et_a_anis_C.jpeg",
                'id_aliment' => 3
            ],

        ]);
    }
}
