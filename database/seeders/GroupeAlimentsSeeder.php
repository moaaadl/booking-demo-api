<?php

namespace Database\Seeders;

use App\Models\GroupeAliment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GroupeAlimentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        GroupeAliment::insert([
            [
                'id_groupe_aliment' => 1,
                'nom_groupe_aliment' => 'Légumes et fruits'
            ],
            [
                'id_groupe_aliment' => 2,
                'nom_groupe_aliment' => 'Pain/céréale/produit de boulangerie'
            ],
            [
                'id_groupe_aliment' => 3,
                'nom_groupe_aliment' => 'Pate/Riz et autres grains'
            ],
            [
                'id_groupe_aliment' => 4,
                'nom_groupe_aliment' => 'Lait/produits laitiers'
            ],
            [
                'id_groupe_aliment' => 5,
                'nom_groupe_aliment' => 'Viande/volaille/poisson et fruit de mer'
            ],
            [
                'id_groupe_aliment' => 6,
                'nom_groupe_aliment' => 'Légumineuses/soya/noix et graines'
            ],
            [
                'id_groupe_aliment' => 7,
                'nom_groupe_aliment' => 'Oeufs/ plats à base d\'oeuf'
            ],
            [
                'id_groupe_aliment' => 8,
                'nom_groupe_aliment' => 'Repas rapide/ aliment de restauration rapide'
            ],
            [
                'id_groupe_aliment' => 9,
                'nom_groupe_aliment' => 'Dessert'
            ],
            [
                'id_groupe_aliment' => 10,
                'nom_groupe_aliment' => 'Boisson'
            ],
            [
                'id_groupe_aliment' => 11,
                'nom_groupe_aliment' => 'Grignotine salée'
            ],
            [
                'id_groupe_aliment' => 12,
                'nom_groupe_aliment' => 'Substitut de repas/supplément alimentaire'
            ],
            [
                'id_groupe_aliment' => 13,
                'nom_groupe_aliment' => 'Huile et gras'
            ],
            [
                'id_groupe_aliment' => 14,
                'nom_groupe_aliment' => 'Sucre/tartinade/chocolat/bonbon'
            ]
        ]);
    }
}
